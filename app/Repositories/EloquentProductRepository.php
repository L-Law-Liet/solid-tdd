<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\Shopify\ProductRepositoryInterface;
use App\DTOs\Shopify\ProductDTO;
use App\DTOs\Shopify\VariantDTO;
use App\Models\Product;
use App\Models\ProductVariant;

final class EloquentProductRepository implements ProductRepositoryInterface
{
    public function findByShopifyId(int $shopifyId): ?object
    {
        return Product::where('shopify_id', $shopifyId)->first();
    }

    public function create(ProductDTO $productDTO): object
    {
        $product = Product::create([
            'shopify_id' => $productDTO->id,
            'title' => $productDTO->title,
            'handle' => $productDTO->handle,
            'body_html' => $productDTO->bodyHtml,
            'vendor' => $productDTO->vendor,
            'product_type' => $productDTO->productType,
            'status' => $productDTO->status,
        ]);

        $this->syncVariants($product, $productDTO->variants);

        return $product->fresh();
    }

    public function update(object $product, ProductDTO $productDTO): object
    {
        $product->update([
            'title' => $productDTO->title,
            'handle' => $productDTO->handle,
            'body_html' => $productDTO->bodyHtml,
            'vendor' => $productDTO->vendor,
            'product_type' => $productDTO->productType,
            'status' => $productDTO->status,
        ]);

        $this->syncVariants($product, $productDTO->variants);

        return $product->fresh();
    }

    public function delete(object $product): bool
    {
        return (bool) $product->delete();
    }

    public function all(): iterable
    {
        return Product::with('variants')->get();
    }

    /**
     * @param  VariantDTO[]  $variants
     */
    private function syncVariants(Product $product, array $variants): void
    {
        $shopifyIds = array_map(fn (VariantDTO $v) => $v->id, $variants);

        $product->variants()
            ->whereNotIn('shopify_id', array_filter($shopifyIds))
            ->delete();

        foreach ($variants as $variantDTO) {
            ProductVariant::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'shopify_id' => $variantDTO->id,
                ],
                [
                    'title' => $variantDTO->title,
                    'price' => $variantDTO->price,
                    'sku' => $variantDTO->sku,
                    'inventory_quantity' => $variantDTO->inventoryQuantity,
                ]
            );
        }
    }
}
