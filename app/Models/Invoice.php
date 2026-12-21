<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class)->select('id', 'name', 'phone', 'email', 'address', 'total_point');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'invoice_id');
    }

    public function bankTransactions()
    {
        return $this->hasMany(BankTransaction::class, 'invoice_id')->orderBy('date', 'asc');
    }

    //created by
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by')->select('id', 'name');
    }
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by')->select('id', 'name');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function installment()
    {
        return $this->hasOne(Installment::class);
    }

    public function editLogs()
    {
        return $this->hasMany(InvoiceEditLog::class, 'invoice_id')->orderBy('created_at', 'desc');
    }




    public static function getFakeSum($query, $column = 'total_amount')
    {
        // যদি কোয়েরি বিল্ডার হয়, তাহলে তা এক্সিকিউট করবেন, কিন্তু ফিল্টারিং পরে করবেন
        if ($query instanceof \Illuminate\Database\Eloquent\Builder) {
            $invoices = $query->get();
        } elseif ($query instanceof \Illuminate\Support\Collection) {
            $invoices = $query;
        } else {
            return 0;
        }

        // শুধু আসল (নন-ফেক) ইনভয়েস রাখুন
        $realInvoices = self::filterRealInvoices($invoices);

        return $realInvoices->sum($column);
    }

    /**
     * একটি কালেকশন থেকে শুধু আসল ইনভয়েস রিটার্ন করে (ফেক বাদ দিয়ে)
     */
    public static function filterRealInvoices($invoices)
    {
        if ($invoices instanceof \Illuminate\Database\Eloquent\Builder) {
            $invoices = $invoices->get();
        }

        $user = auth()->user();
        if (!$user || $user->fake_sale_percentage <= 0) {
            // ফেক সেল নেই, সব ইনভয়েস আসল
            return $invoices;
        }

        // ব্রাঞ্চ অনুযায়ী গ্রুপ করুন
        $grouped = $invoices->groupBy('branch_id');
        $real = collect();

        foreach ($grouped as $branchId => $branchInvoices) {
            // ব্রাঞ্চের ইনভয়েসগুলো সর্বশেষ ক্রমে সাজান (তারিখ অনুযায়ী)
            $sorted = $branchInvoices->sortByDesc('created_at');
            $total = $sorted->count();
            $fakeCount = ceil(($total * $user->fake_sale_percentage) / 100);

            // সর্বশেষ $fakeCount টি হলো ফেক – সেগুলো বাদ দিন, বাকিগুলো রাখুন
            $realInvoicesForBranch = $sorted->slice($fakeCount); // প্রথম fakeCount টি বাদ

            $real = $real->merge($realInvoicesForBranch);
        }

        return $real;
    }

    public static function filterByFakeSale($invoices)
    {
        if ($invoices instanceof \Illuminate\Database\Eloquent\Builder) {
            $invoices = $invoices->orderBy('created_at', 'desc')->get();
        } else if ($invoices instanceof \Illuminate\Support\Collection) {
            $invoices = $invoices->sortByDesc('created_at');
        }

        $user = auth()->user();
        if (!$user) {
            return $invoices;
        }

        $grouped = $invoices->groupBy('branch_id');
        $filtered = collect();

        foreach ($grouped as $branchId => $branchInvoices) {
            if ($user->fake_sale_percentage > 0) {
                $count = $branchInvoices->count();
                $limit = ceil(($count * $user->fake_sale_percentage) / 100);
                // skip() দিয়ে সর্বশেষ $limit টি ফেক ইনভয়েস বাদ দিন
                $filtered = $filtered->merge($branchInvoices->skip($limit));
            } else {
                $filtered = $filtered->merge($branchInvoices);
            }
        }
        return $filtered;
    }

    /**
     * Attribute each invoice's sale amount, paid amount, COGS, and profit to the given date range [$sdate, $edate].
     * Cross-date edit/exchange payments (invpay_edit / rtn_pay_edit) are attributed to the edit date,
     * while the original date reflects the pre-edit amount, preserving exact conservation across all dates
     * without ever splitting item quantities into decimals.
     */
    public static function attributeInvoicesToDateRange($invoices, string $sdate, string $edate)
    {
        $result = collect();

        foreach ($invoices as $inv) {
            if ((int) ($inv->status ?? 0) === 2) {
                continue;
            }
            $invDate = $inv->date ? date('Y-m-d', strtotime($inv->date)) : null;
            $inRange = ($invDate !== null && $invDate >= $sdate && $invDate <= $edate);

            $editTxs = $inv->relationLoaded('bankTransactions')
                ? $inv->bankTransactions->whereIn('pay_type', ['invpay_edit', 'rtn_pay_edit'])
                : BankTransaction::where('invoice_id', $inv->id)
                    ->whereIn('pay_type', ['invpay_edit', 'rtn_pay_edit'])
                    ->get();

            $inRangeEditDelta = 0.0;
            $outsideRangeEditDelta = 0.0;
            $latestEditDateInRange = null;

            foreach ($editTxs as $tx) {
                $txDate = $tx->date ? date('Y-m-d', strtotime($tx->date)) : null;
                if (!$txDate) {
                    continue;
                }
                $signed = ($tx->pay_type === 'invpay_edit') ? (float) $tx->amount : -(float) $tx->amount;
                if ($txDate >= $sdate && $txDate <= $edate) {
                    $inRangeEditDelta += $signed;
                    if ($latestEditDateInRange === null || $txDate > $latestEditDateInRange) {
                        $latestEditDateInRange = $txDate;
                    }
                } else {
                    $outsideRangeEditDelta += $signed;
                }
            }

            if ($inRange) {
                $attributedAmount = round((float) $inv->total_amount - $outsideRangeEditDelta, 2);
                $attributedPaid = round(max(0, (float) $inv->total_paid - $outsideRangeEditDelta), 2);
                $attributedDue = round((float) ($inv->total_due ?? 0), 2);
                $isEditOnly = false;
                $displayDate = $invDate;
            } else {
                if (abs($inRangeEditDelta) < 0.005) {
                    continue;
                }
                $attributedAmount = round($inRangeEditDelta, 2);
                $attributedPaid = round($inRangeEditDelta, 2);
                $attributedDue = 0.0;
                $isEditOnly = true;
                $displayDate = $latestEditDateInRange ?? $edate;
            }

            // Compute net COGS for this invoice and attribute proportionally if split across dates
            $invItems = $inv->relationLoaded('invoiceItems')
                ? $inv->invoiceItems
                : InvoiceItem::where('invoice_id', $inv->id)->get();

            $invNetCogs = 0.0;
            foreach ($invItems as $item) {
                $grossMain = (float) $item->main_qty;
                $unitCost = $grossMain > 0 ? ((float) $item->pur_subtotal / $grossMain) : 0.0;
                $invNetCogs += max(0, (float) $item->pur_subtotal - ($unitCost * (float) $item->rtn_main));
            }

            if ($isEditOnly || abs($outsideRangeEditDelta) > 0.005) {
                $ratio = ((float) $inv->total_amount > 0) ? ($attributedAmount / (float) $inv->total_amount) : 0.0;
                $attributedCogs = round($invNetCogs * $ratio, 2);
            } else {
                $attributedCogs = round($invNetCogs, 2);
            }

            $inv->attributed_amount = $attributedAmount;
            $inv->attributed_paid = $attributedPaid;
            $inv->attributed_due = $attributedDue;
            $inv->attributed_cogs = $attributedCogs;
            $inv->attributed_profit = round($attributedAmount - $attributedCogs, 2);
            $inv->is_edit_adjustment_only = $isEditOnly;
            $inv->outside_edit_delta = round($outsideRangeEditDelta, 2);
            $inv->in_range_edit_delta = round($inRangeEditDelta, 2);
            $inv->display_date = $displayDate;

            $result->push($inv);
        }

        return $result;
    }

    /**
     * Single source of truth for date-range sale totals across Dashboard, Sale List, Sale Report,
     * Daily Report, User Sell Report, Item Sale Report, and Profit & Loss.
     */
    public static function getDateRangeSaleSummary(string $sdate, string $edate, ?int $branchId = null, ?int $userId = null): array
    {
        $query = self::with([
            'bankTransactions' => function ($q) {
                $q->whereIn('pay_type', ['invpay_edit', 'rtn_pay_edit']);
            },
            'invoiceItems',
        ])->where(function ($q) {
            $q->whereNull('status')->orWhere('status', '!=', 2);
        })->where(function ($q) use ($sdate, $edate) {
            $q->whereBetween('date', [$sdate, $edate])
              ->orWhereHas('bankTransactions', function ($bq) use ($sdate, $edate) {
                  $bq->whereIn('pay_type', ['invpay_edit', 'rtn_pay_edit'])
                     ->whereBetween('date', [$sdate, $edate]);
              });
        });

        if ($branchId) {
            $query->where('branch_id', $branchId);
        }
        if ($userId) {
            $query->where('created_by', $userId);
        }

        $filtered = self::filterByFakeSale($query);
        $attributed = self::attributeInvoicesToDateRange($filtered, $sdate, $edate);

        $totalSale = round((float) $attributed->sum('attributed_amount'), 2);
        $totalDiscount = round((float) $attributed->where('is_edit_adjustment_only', false)->sum('discount_amount'), 2);
        $totalCogs = round((float) $attributed->sum('attributed_cogs'), 2);
        $totalProfit = round($totalSale - $totalCogs, 2);

        return [
            'invoices'       => $attributed,
            'total_sale'     => $totalSale,
            'total_discount' => $totalDiscount,
            'total_cogs'     => $totalCogs,
            'total_profit'   => $totalProfit,
        ];
    }
}
