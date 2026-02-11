<?php

declare(strict_types=1);

namespace App\Contracts\Shopify;

use App\DTOs\Shopify\ProductDTO;

interface ProductRepositoryInterface
{
    public function findByShopifyId(int $shopifyId): ?object;

    public function create(ProductDTO $product): object;

    public function update(object $product, ProductDTO $data): object;

    public function delete(object $product): bool;

    /**
     * @return iterable<object>
     */
    public function all(): iterable;
}
