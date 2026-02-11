<?php

declare(strict_types=1);

namespace Tests\Unit\Shopify;

use App\Contracts\Shopify\HttpClientInterface;
use App\Contracts\Shopify\ShopifyApiClientInterface;
use App\DTOs\Shopify\ProductDTO;
use App\Services\Shopify\ShopifyApiClient;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class ShopifyApiClientTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private HttpClientInterface $httpClient;

    private ShopifyApiClientInterface $apiClient;

    protected function setUp(): void
    {
        parent::setUp();

        $this->httpClient = Mockery::mock(HttpClientInterface::class);
        $this->apiClient = new ShopifyApiClient(
            httpClient: $this->httpClient,
            shopDomain: 'test-store.myshopify.com',
            accessToken: 'test-access-token',
            apiVersion: '2024-01',
        );
    }

    #[Test]
    public function it_implements_shopify_api_client_interface(): void
    {
        $this->assertInstanceOf(ShopifyApiClientInterface::class, $this->apiClient);
    }

    #[Test]
    public function it_fetches_all_products(): void
    {
        $responseData = [
            'products' => [
                [
                    'id' => 123456789,
                    'title' => 'Product 1',
                    'handle' => 'product-1',
                    'body_html' => '<p>Description 1</p>',
                    'vendor' => 'Vendor',
                    'product_type' => 'Type',
                    'status' => 'active',
                    'variants' => [],
                ],
                [
                    'id' => 987654321,
                    'title' => 'Product 2',
                    'handle' => 'product-2',
                    'body_html' => '<p>Description 2</p>',
                    'vendor' => 'Vendor',
                    'product_type' => 'Type',
                    'status' => 'active',
                    'variants' => [],
                ],
            ],
        ];

        $this->httpClient
            ->shouldReceive('get')
            ->once()
            ->with(
                'https://test-store.myshopify.com/admin/api/2024-01/products.json',
                ['limit' => 50],
                [
                    'X-Shopify-Access-Token' => 'test-access-token',
                    'Content-Type' => 'application/json',
                ]
            )
            ->andReturn($responseData);

        $products = $this->apiClient->getProducts(limit: 50);

        $this->assertCount(2, $products);
        $this->assertContainsOnlyInstancesOf(ProductDTO::class, $products);
        $this->assertEquals('Product 1', $products[0]->title);
        $this->assertEquals('Product 2', $products[1]->title);
    }

    #[Test]
    public function it_fetches_single_product_by_id(): void
    {
        $responseData = [
            'product' => [
                'id' => 123456789,
                'title' => 'Single Product',
                'handle' => 'single-product',
                'body_html' => '<p>Description</p>',
                'vendor' => 'Vendor',
                'product_type' => 'Type',
                'status' => 'active',
                'variants' => [
                    [
                        'id' => 111111,
                        'product_id' => 123456789,
                        'title' => 'Default',
                        'price' => '29.99',
                        'sku' => 'SKU-001',
                        'inventory_quantity' => 5,
                    ],
                ],
            ],
        ];

        $this->httpClient
            ->shouldReceive('get')
            ->once()
            ->with(
                'https://test-store.myshopify.com/admin/api/2024-01/products/123456789.json',
                [],
                [
                    'X-Shopify-Access-Token' => 'test-access-token',
                    'Content-Type' => 'application/json',
                ]
            )
            ->andReturn($responseData);

        $product = $this->apiClient->getProduct(123456789);

        $this->assertInstanceOf(ProductDTO::class, $product);
        $this->assertEquals(123456789, $product->id);
        $this->assertEquals('Single Product', $product->title);
        $this->assertCount(1, $product->variants);
    }

    #[Test]
    public function it_creates_new_product(): void
    {
        $newProduct = new ProductDTO(
            id: null,
            title: 'New Product',
            handle: 'new-product',
            bodyHtml: '<p>New Description</p>',
            vendor: 'New Vendor',
            productType: 'New Type',
            status: 'draft',
            variants: [],
        );

        $responseData = [
            'product' => [
                'id' => 999999999,
                'title' => 'New Product',
                'handle' => 'new-product',
                'body_html' => '<p>New Description</p>',
                'vendor' => 'New Vendor',
                'product_type' => 'New Type',
                'status' => 'draft',
                'variants' => [],
            ],
        ];

        $this->httpClient
            ->shouldReceive('post')
            ->once()
            ->with(
                'https://test-store.myshopify.com/admin/api/2024-01/products.json',
                ['product' => $newProduct->toArray()],
                [
                    'X-Shopify-Access-Token' => 'test-access-token',
                    'Content-Type' => 'application/json',
                ]
            )
            ->andReturn($responseData);

        $createdProduct = $this->apiClient->createProduct($newProduct);

        $this->assertInstanceOf(ProductDTO::class, $createdProduct);
        $this->assertEquals(999999999, $createdProduct->id);
        $this->assertEquals('New Product', $createdProduct->title);
    }

    #[Test]
    public function it_updates_existing_product(): void
    {
        $product = new ProductDTO(
            id: 123456789,
            title: 'Updated Product',
            handle: 'updated-product',
            bodyHtml: '<p>Updated Description</p>',
            vendor: 'Updated Vendor',
            productType: 'Updated Type',
            status: 'active',
            variants: [],
        );

        $responseData = [
            'product' => [
                'id' => 123456789,
                'title' => 'Updated Product',
                'handle' => 'updated-product',
                'body_html' => '<p>Updated Description</p>',
                'vendor' => 'Updated Vendor',
                'product_type' => 'Updated Type',
                'status' => 'active',
                'variants' => [],
            ],
        ];

        $this->httpClient
            ->shouldReceive('put')
            ->once()
            ->with(
                'https://test-store.myshopify.com/admin/api/2024-01/products/123456789.json',
                ['product' => $product->toArray()],
                [
                    'X-Shopify-Access-Token' => 'test-access-token',
                    'Content-Type' => 'application/json',
                ]
            )
            ->andReturn($responseData);

        $updatedProduct = $this->apiClient->updateProduct($product);

        $this->assertInstanceOf(ProductDTO::class, $updatedProduct);
        $this->assertEquals('Updated Product', $updatedProduct->title);
    }

    #[Test]
    public function it_deletes_product(): void
    {
        $this->httpClient
            ->shouldReceive('delete')
            ->once()
            ->with(
                'https://test-store.myshopify.com/admin/api/2024-01/products/123456789.json',
                [
                    'X-Shopify-Access-Token' => 'test-access-token',
                    'Content-Type' => 'application/json',
                ]
            )
            ->andReturn(true);

        $result = $this->apiClient->deleteProduct(123456789);

        $this->assertTrue($result);
    }
}
