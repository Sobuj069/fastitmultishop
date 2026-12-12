<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'shop_name',
        'address',
        'logo',
        'status',
        'created_by',
    ];

    protected static function booted()
    {
        if (env('HIDE_ADMIN_BRANCH') === 'yes') {
            static::addGlobalScope('hideAdminBranch', function ($builder) {
                $hasIdBound = false;
                foreach ($builder->getQuery()->wheres as $where) {
                    if (isset($where['column']) && (
                        $where['column'] === 'id' || 
                        $where['column'] === 'branches.id'
                    )) {
                        $hasIdBound = true;
                        break;
                    }
                }
                if (!$hasIdBound) {
                    $builder->where('branches.id', '!=', 1);
                }
            });
        }
    }

    /**
     * Check all transactional and linked tables to determine if this branch
     * has any records preventing safe deletion.
     *
     * @return array<int, string>
     */
    public function getDeletionBlockers(): array
    {
        $blockers = [];

        if ((int) $this->id === 1) {
            $blockers[] = __('System Admin Branch');
            return $blockers;
        }

        $branchId = (int) $this->id;

        // Single-column branch_id checks grouped by human-readable category
        $checks = [
            'Sales'                 => ['invoices', 'invoice_items'],
            'Purchases'             => ['purchases', 'purchase_items'],
            'Bank Transactions'     => ['bank_transactions'],
            'Transactions / Ledger' => ['transactions'],
            'Payments'              => ['actual_payments'],
            'Expenses'              => ['expenses'],
            'Sale Returns'          => ['return_tbls', 'return_items'],
            'Purchase Returns'      => ['return_purchases', 'return_purchase_items'],
            'Damages'               => ['damages', 'damage_items'],
            'Stock Adjustments'     => ['adjust_stocks', 'adjust_stock_items'],
            'Stock Audits'          => ['stock_audits'],
            'Installments'          => ['installments'],
            'Pre-Orders'            => ['pre_orders'],
            'Quotations'            => ['quotations'],
            'Hold Invoices'         => ['hold_invoices'],
            'Services'              => ['service_receives', 'service_invoices'],
            'Warranties'            => ['warranties', 'warranty_claims'],
            'Payroll / Employees'   => ['employee_payments', 'employees', 'payrolls'],
            'Assets'                => ['assets'],
            'Users'                 => ['users'],
            'Customers'             => ['customers'],
            'Suppliers'             => ['suppliers'],
            'Serial / IMEI Stock'   => ['serial_numbers'],
        ];

        foreach ($checks as $label => $tables) {
            foreach ($tables as $table) {
                if (Schema::hasTable($table) && Schema::hasColumn($table, 'branch_id')) {
                    if (DB::table($table)->where('branch_id', $branchId)->exists()) {
                        $blockers[] = __($label);
                        break;
                    }
                }
            }
        }

        // Stock transfers (from_branch_id / to_branch_id)
        foreach (['transfers', 'transfer_items'] as $transferTable) {
            if (Schema::hasTable($transferTable)) {
                $hasFrom = Schema::hasColumn($transferTable, 'from_branch_id')
                    && DB::table($transferTable)->where('from_branch_id', $branchId)->exists();
                $hasTo = Schema::hasColumn($transferTable, 'to_branch_id')
                    && DB::table($transferTable)->where('to_branch_id', $branchId)->exists();
                if ($hasFrom || $hasTo) {
                    $blockers[] = __('Stock Transfers');
                    break;
                }
            }
        }

        return array_values(array_unique($blockers));
    }

    /**
     * Determine whether this branch can be safely deleted.
     */
    public function canBeDeleted(): bool
    {
        return empty($this->getDeletionBlockers());
    }
}
