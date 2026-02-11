<?php

declare(strict_types=1);

namespace Tests\Unit\Shopify;

use App\DTOs\Shopify\ProductDTO;
use App\DTOs\Shopify\VariantDTO;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ProductDTOTest extends TestCase
{
    #[Test]
    public function it_creates_product_from_array(): void
    {
        $data = [
            'id' => 123456789,
            'title' => 'Test Product',
            'handle' => 'test-product',
            'body_html' => '<p>Description</p>',
            'vendor' => 'Test Vendor',
            'product_type' => 'Shoes',
            'status' => 'active',
            'variants' => [
                [
                    'id' => 987654321,
                    'product_id' => 123456789,
                    'title' => 'Default',
                    'price' => '99.99',
                    'sku' => 'TEST-SKU-001',
                    'inventory_quantity' => 10,
                ],
            ],
        ];

        $product = ProductDTO::fromArray($data);

        $this->assertEquals(123456789, $product->id);
        $this->assertEquals('Test Product', $product->title);
        $this->assertEquals('test-product', $product->handle);
        $this->assertEquals('<p>Description</p>', $product->bodyHtml);
        $this->assertEquals('Test Vendor', $product->vendor);
        $this->assertEquals('Shoes', $product->productType);
        $this->assertEquals('active', $product->status);
        $this->assertCount(1, $product->variants);
        $this->assertInstanceOf(VariantDTO::class, $product->variants[0]);
    }

    #[Test]
    public function it_converts_product_to_array(): void
    {
        $product = new ProductDTO(
            id: 123456789,
            title: 'Test Product',
            handle: 'test-product',
            bodyHtml: '<p>Description</p>',
            vendor: 'Test Vendor',
            productType: 'Shoes',
            status: 'active',
            variants: [
                new VariantDTO(
                    id: 987654321,
                    productId: 123456789,
                    title: 'Default',
                    price: '99.99',
                    sku: 'TEST-SKU-001',
                    inventoryQuantity: 10,
                ),
            ],
        );

        $array = $product->toArray();

        $this->assertEquals(123456789, $array['id']);
        $this->assertEquals('Test Product', $array['title']);
        $this->assertArrayHasKey('variants', $array);
        $this->assertCount(1, $array['variants']);
    }

    #[Test]
    public function it_handles_empty_variants(): void
    {
        $data = [
            'id' => 123456789,
            'title' => 'Test Product',
            'handle' => 'test-product',
            'body_html' => null,
            'vendor' => 'Test Vendor',
            'product_type' => 'Shoes',
            'status' => 'draft',
        ];

        $product = ProductDTO::fromArray($data);

        $this->assertEmpty($product->variants);
        $this->assertNull($product->bodyHtml);
    }
}
