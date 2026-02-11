<?php

declare(strict_types=1);

namespace App\Services\Shopify;

use App\Contracts\Shopify\HttpClientInterface;
use App\Contracts\Shopify\ShopifyApiClientInterface;
use App\DTOs\Shopify\ProductDTO;

final class ShopifyApiClient implements ShopifyApiClientInterface
{
    private readonly string $baseUrl;

    /**
     * @var array<string, string>
     */
    private readonly array $defaultHeaders;

    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly string $shopDomain,
        private readonly string $accessToken,
        private readonly string $apiVersion = '2024-01',
    ) {
        $this->baseUrl = "https://{$this->shopDomain}/admin/api/{$this->apiVersion}";
        $this->defaultHeaders = [
            'X-Shopify-Access-Token' => $this->accessToken,
            'Content-Type' => 'application/json',
        ];
    }

    public function getProducts(int $limit = 50): array
    {
        $response = $this->httpClient->get(
            url: "{$this->baseUrl}/products.json",
            query: ['limit' => $limit],
            headers: $this->defaultHeaders,
        );

        $products = $response['products'] ?? [];

        return array_map(
            fn (array $product) => ProductDTO::fromArray($product),
            $products
        );
    }

    public function getProduct(int $productId): ProductDTO
    {
        $response = $this->httpClient->get(
            url: "{$this->baseUrl}/products/{$productId}.json",
            query: [],
            headers: $this->defaultHeaders,
        );

        return ProductDTO::fromArray($response['product']);
    }

    public function createProduct(ProductDTO $product): ProductDTO
    {
        $response = $this->httpClient->post(
            url: "{$this->baseUrl}/products.json",
            data: ['product' => $product->toArray()],
            headers: $this->defaultHeaders,
        );

        return ProductDTO::fromArray($response['product']);
    }

    public function updateProduct(ProductDTO $product): ProductDTO
    {
        if ($product->id === null) {
            throw new \InvalidArgumentException('Product ID is required for update');
        }

        $response = $this->httpClient->put(
            url: "{$this->baseUrl}/products/{$product->id}.json",
            data: ['product' => $product->toArray()],
            headers: $this->defaultHeaders,
        );

        return ProductDTO::fromArray($response['product']);
    }

    public function deleteProduct(int $productId): bool
    {
        return $this->httpClient->delete(
            url: "{$this->baseUrl}/products/{$productId}.json",
            headers: $this->defaultHeaders,
        );
    }
}
