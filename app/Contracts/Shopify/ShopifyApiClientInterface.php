<?php

declare(strict_types=1);

namespace App\Contracts\Shopify;

use App\DTOs\Shopify\ProductDTO;

interface ShopifyApiClientInterface
{
    /**
     * @return ProductDTO[]
     */
    public function getProducts(int $limit = 50): array;

    public function getProduct(int $productId): ProductDTO;

    public function createProduct(ProductDTO $product): ProductDTO;

    public function updateProduct(ProductDTO $product): ProductDTO;

    public function deleteProduct(int $productId): bool;
}
