<?php

declare(strict_types=1);

namespace Tests\Unit\Shopify;

use App\Actions\Shopify\SyncProductsAction;
use App\Contracts\Shopify\ProductRepositoryInterface;
use App\Contracts\Shopify\ShopifyApiClientInterface;
use App\DTOs\Shopify\ProductDTO;
use App\DTOs\Shopify\SyncResultDTO;
use Mockery;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class SyncProductsActionTest extends TestCase
{
    use MockeryPHPUnitIntegration;

    private ShopifyApiClientInterface $apiClient;

    private ProductRepositoryInterface $productRepository;

    private SyncProductsAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->apiClient = Mockery::mock(ShopifyApiClientInterface::class);
        $this->productRepository = Mockery::mock(ProductRepositoryInterface::class);

        $this->action = new SyncProductsAction(
            apiClient: $this->apiClient,
            productRepository: $this->productRepository,
        );
    }

    #[Test]
    public function it_syncs_new_products_from_shopify(): void
    {
        $shopifyProducts = [
            new ProductDTO(
                id: 123,
                title: 'Product 1',
                handle: 'product-1',
                bodyHtml: null,
                vendor: 'Vendor',
                productType: 'Type',
                status: 'active',
                variants: [],
            ),
            new ProductDTO(
                id: 456,
                title: 'Product 2',
                handle: 'product-2',
                bodyHtml: null,
                vendor: 'Vendor',
                productType: 'Type',
                status: 'active',
                variants: [],
            ),
        ];

        $this->apiClient
            ->shouldReceive('getProducts')
            ->once()
            ->with(250)
            ->andReturn($shopifyProducts);

        $this->productRepository
            ->shouldReceive('findByShopifyId')
            ->with(123)
            ->once()
            ->andReturnNull();

        $this->productRepository
            ->shouldReceive('findByShopifyId')
            ->with(456)
            ->once()
            ->andReturnNull();

        $this->productRepository
            ->shouldReceive('create')
            ->twice();

        $result = $this->action->execute();

        $this->assertInstanceOf(SyncResultDTO::class, $result);
        $this->assertEquals(2, $result->created);
        $this->assertEquals(0, $result->updated);
        $this->assertEquals(0, $result->failed);
    }

    #[Test]
    public function it_updates_existing_products(): void
    {
        $shopifyProduct = new ProductDTO(
            id: 123,
            title: 'Updated Product',
            handle: 'updated-product',
            bodyHtml: null,
            vendor: 'Vendor',
            productType: 'Type',
            status: 'active',
            variants: [],
        );

        $existingProduct = (object) ['id' => 1, 'shopify_id' => 123];

        $this->apiClient
            ->shouldReceive('getProducts')
            ->once()
            ->andReturn([$shopifyProduct]);

        $this->productRepository
            ->shouldReceive('findByShopifyId')
            ->with(123)
            ->once()
            ->andReturn($existingProduct);

        $this->productRepository
            ->shouldReceive('update')
            ->once()
            ->with($existingProduct, Mockery::type(ProductDTO::class));

        $result = $this->action->execute();

        $this->assertEquals(0, $result->created);
        $this->assertEquals(1, $result->updated);
        $this->assertEquals(0, $result->failed);
    }

    #[Test]
    public function it_handles_sync_failures_gracefully(): void
    {
        $shopifyProducts = [
            new ProductDTO(
                id: 123,
                title: 'Product 1',
                handle: 'product-1',
                bodyHtml: null,
                vendor: 'Vendor',
                productType: 'Type',
                status: 'active',
                variants: [],
            ),
        ];

        $this->apiClient
            ->shouldReceive('getProducts')
            ->once()
            ->andReturn($shopifyProducts);

        $this->productRepository
            ->shouldReceive('findByShopifyId')
            ->with(123)
            ->once()
            ->andReturnNull();

        $this->productRepository
            ->shouldReceive('create')
            ->once()
            ->andThrow(new \Exception('Database error'));

        $result = $this->action->execute();

        $this->assertEquals(0, $result->created);
        $this->assertEquals(0, $result->updated);
        $this->assertEquals(1, $result->failed);
        $this->assertNotEmpty($result->errors);
    }

    #[Test]
    public function it_returns_sync_summary(): void
    {
        $this->apiClient
            ->shouldReceive('getProducts')
            ->once()
            ->andReturn([]);

        $result = $this->action->execute();

        $this->assertInstanceOf(SyncResultDTO::class, $result);
        $this->assertEquals(0, $result->total());
    }
}
