<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResyncProductStock extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock:resync
                            {--product= : Resync only a specific product ID}
                            {--unit= : Resync all products belonging to a specific unit ID}
                            {--dry-run : Preview changes without writing to the database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate purchase_items.stock_qty from actual transactions using current unit conversion factors';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $productId = $this->option('product');
        $unitId = $this->option('unit');

        $query = Product::with('unit.related_unit')->where('is_service', 0);

        if ($productId) {
            $query->where('id', $productId);
        }
        if ($unitId) {
            $query->where('unit_id', $unitId);
        }

        $products = $query->orderBy('id', 'asc')->get();

        if ($products->isEmpty()) {
            $this->warn('No matching products found.');
            return self::SUCCESS;
        }

        $this->info(($dryRun ? '[DRY RUN] ' : '') . "Checking {$products->count()} product(s)...");

        $changedProducts = 0;
        $changedBatches = 0;

        $run = function () use ($products, $dryRun, &$changedProducts, &$changedBatches) {
            foreach ($products as $product) {
                $res = resyncProductStockQty($product->id, $dryRun);
                if ($res['updated'] > 0) {
                    $changedProducts++;
                    $changedBatches += $res['updated'];
                    $unitName = $product->unit?->name ?? 'unit';
                    $subName  = $product->unit?->related_unit?->name;
                    $unitLabel = $subName ? "{$subName} (1 {$unitName} = {$product->unit->related_value} {$subName})" : $unitName;
                    $this->line(sprintf(
                        '  Product #%d (%s): %s -> %s [%s] (%d batch%s)',
                        $product->id,
                        $product->name,
                        $res['before'],
                        $res['after'],
                        $unitLabel,
                        $res['updated'],
                        $res['updated'] === 1 ? '' : 'es'
                    ));
                }
            }
        };

        if ($dryRun) {
            $run();
            $this->info("[DRY RUN] {$changedProducts} product(s) ({$changedBatches} batch(es)) would be updated.");
        } else {
            DB::transaction($run);
            $this->info("Done! Updated {$changedProducts} product(s) ({$changedBatches} batch(es)).");
        }

        return self::SUCCESS;
    }
}
