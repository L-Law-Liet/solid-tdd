<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Actions\Shopify\SyncProductsAction;
use Illuminate\Console\Command;

final class SyncShopifyProductsCommand extends Command
{
    protected $signature = 'shopify:sync-products {--limit=250 : Maximum number of products to fetch}';

    protected $description = 'Synchronize products from Shopify to local database';

    public function handle(SyncProductsAction $action): int
    {
        $limit = (int) $this->option('limit');

        $this->info("Starting Shopify product sync (limit: {$limit})...");

        $result = $action->execute($limit);

        $this->newLine();
        $this->info('Sync completed!');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Created', $result->created],
                ['Updated', $result->updated],
                ['Failed', $result->failed],
                ['Total', $result->total()],
            ]
        );

        if (! empty($result->errors)) {
            $this->newLine();
            $this->warn('Errors:');
            foreach ($result->errors as $error) {
                $this->error("  - {$error}");
            }
        }

        return $result->isSuccessful() ? self::SUCCESS : self::FAILURE;
    }
}
