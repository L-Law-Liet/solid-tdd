<?php

declare(strict_types=1);

namespace App\Actions\Shopify;

use App\Contracts\Shopify\ProductRepositoryInterface;
use App\Contracts\Shopify\ShopifyApiClientInterface;
use App\DTOs\Shopify\ProductDTO;
use App\DTOs\Shopify\SyncResultDTO;

final class SyncProductsAction
{
    public function __construct(
        private readonly ShopifyApiClientInterface $apiClient,
        private readonly ProductRepositoryInterface $productRepository,
    ) {}

    public function execute(int $limit = 250): SyncResultDTO
    {
        $created = 0;
        $updated = 0;
        $failed = 0;
        $errors = [];

        $shopifyProducts = $this->apiClient->getProducts($limit);

        foreach ($shopifyProducts as $shopifyProduct) {
            try {
                $this->syncProduct($shopifyProduct, $created, $updated);
            } catch (\Throwable $e) {
                $failed++;
                $errors[] = "Product {$shopifyProduct->id}: {$e->getMessage()}";
            }
        }

        return new SyncResultDTO(
            created: $created,
            updated: $updated,
            failed: $failed,
            errors: $errors,
        );
    }

    private function syncProduct(ProductDTO $shopifyProduct, int &$created, int &$updated): void
    {
        $existingProduct = $this->productRepository->findByShopifyId($shopifyProduct->id);

        if ($existingProduct === null) {
            $this->productRepository->create($shopifyProduct);
            $created++;
        } else {
            $this->productRepository->update($existingProduct, $shopifyProduct);
            $updated++;
        }
    }
}
