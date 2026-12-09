<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixSplitInvoiceItems extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:fix-split-items {--dry-run : Preview repairs without modifying the database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Merge ratio-split fractional invoice_items rows into whole-quantity rows and align dates with their parent invoice';

    /**
     * Snap values very close to an integer (e.g., 0.8079 + 0.1921 = 1.0000) to the exact integer.
     */
    private function snapQuantity(float $val): float
    {
        $rounded = round($val);
        if (abs($val - $rounded) < 0.02) {
            return (float) $rounded;
        }
        return round($val, 2);
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $mergedGroups = 0;
        $deletedRows = 0;
        $dateFixedRows = 0;
        $invoicesAffected = 0;

        $this->info($dryRun ? 'Running in DRY-RUN mode (no database writes)...' : 'Repairing split invoice_items...');

        Invoice::with('invoiceItems')->chunkById(200, function ($invoices) use ($dryRun, &$mergedGroups, &$deletedRows, &$dateFixedRows, &$invoicesAffected) {
            foreach ($invoices as $invoice) {
                $items = $invoice->invoiceItems;
                if ($items->isEmpty()) {
                    continue;
                }

                $invoiceChanged = false;
                $groups = $items->groupBy(function ($item) {
                    return $item->product_id . '_' . ($item->product_variation_id ?? 0) . '_' . ((int) ($item->is_return ?? 0));
                });

                $processInvoice = function () use ($invoice, $groups, $dryRun, &$mergedGroups, &$deletedRows, &$dateFixedRows, &$invoiceChanged) {
                    foreach ($groups as $group) {
                        if ($group->count() > 1) {
                            $hasFractional = $group->contains(function ($it) {
                                $q = (float) $it->main_qty;
                                return abs($q - round($q)) >= 0.001;
                            });
                            $hasDifferentDates = $group->pluck('date')->unique()->count() > 1;

                            if ($hasFractional || $hasDifferentDates) {
                                $keeper = $group->first();
                                $extras = $group->slice(1);

                                $mainQty = $this->snapQuantity((float) $group->sum('main_qty'));
                                $subQty = $this->snapQuantity((float) $group->sum('sub_qty'));
                                $rtnMain = $this->snapQuantity((float) $group->sum('rtn_main'));
                                $rtnSub = $this->snapQuantity((float) $group->sum('rtn_sub'));
                                $actualMain = $this->snapQuantity(max(0, $mainQty - $rtnMain));
                                $actualSub = $this->snapQuantity(max(0, $subQty - $rtnSub));

                                $subtotal = round((float) $group->sum('subtotal'), 2);
                                $invSubtotal = round((float) $group->sum('inv_subtotal'), 2);
                                $rtnTotal = round((float) $group->sum('rtn_total'), 2);
                                $actualTotal = round(max(0, $subtotal - $rtnTotal), 2);
                                $purSubtotal = round((float) $group->sum('pur_subtotal'), 2);
                                $productDiscount = round((float) $group->sum(fn($i) => (float) ($i->product_discount ?? 0)), 2);

                                $imeis = $group->pluck('imei')
                                    ->filter(fn($v) => !empty($v))
                                    ->flatMap(fn($v) => array_map('trim', explode(',', $v)))
                                    ->filter()
                                    ->unique()
                                    ->implode(',');

                                if (!$dryRun) {
                                    $keeper->update([
                                        'date' => $invoice->date,
                                        'main_qty' => $mainQty,
                                        'sub_qty' => $subQty,
                                        'actual_main' => $actualMain,
                                        'actual_sub' => $actualSub,
                                        'rtn_main' => $rtnMain,
                                        'rtn_sub' => $rtnSub,
                                        'subtotal' => $subtotal,
                                        'inv_subtotal' => $invSubtotal,
                                        'actual_total' => $actualTotal,
                                        'pur_subtotal' => $purSubtotal,
                                        'rtn_total' => $rtnTotal,
                                        'product_discount' => $productDiscount,
                                        'imei' => $imeis ?: null,
                                    ]);

                                    InvoiceItem::whereIn('id', $extras->pluck('id'))->delete();
                                }

                                $mergedGroups++;
                                $deletedRows += $extras->count();
                                $invoiceChanged = true;
                                continue;
                            }
                        }

                        // Align item date with invoice date if mismatched
                        foreach ($group as $item) {
                            if ($invoice->date && $item->date !== $invoice->date) {
                                if (!$dryRun) {
                                    $item->update(['date' => $invoice->date]);
                                }
                                $dateFixedRows++;
                                $invoiceChanged = true;
                            }
                        }
                    }
                };

                if ($dryRun) {
                    $processInvoice();
                } else {
                    DB::transaction($processInvoice);
                }

                if ($invoiceChanged) {
                    $invoicesAffected++;
                }
            }
        });

        $this->table(
            ['Metric', 'Count'],
            [
                ['Invoices affected', $invoicesAffected],
                ['Split item groups merged', $mergedGroups],
                ['Redundant split rows deleted', $deletedRows],
                ['Item dates aligned to invoice date', $dateFixedRows],
            ]
        );

        if ($dryRun) {
            $this->warn('Dry-run completed. Re-run without --dry-run to apply changes.');
        } else {
            $this->info('Repair completed successfully.');
        }

        return self::SUCCESS;
    }
}
