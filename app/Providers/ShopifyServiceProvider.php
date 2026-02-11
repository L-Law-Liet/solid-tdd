<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\Shopify\HttpClientInterface;
use App\Contracts\Shopify\ProductRepositoryInterface;
use App\Contracts\Shopify\ShopifyApiClientInterface;
use App\Contracts\Shopify\WebhookHandlerInterface;
use App\Repositories\EloquentProductRepository;
use App\Services\Shopify\GuzzleHttpClient;
use App\Services\Shopify\ShopifyApiClient;
use App\Services\Shopify\Webhooks\CompositeWebhookHandler;
use App\Services\Shopify\Webhooks\ProductCreatedHandler;
use App\Services\Shopify\Webhooks\ProductUpdatedHandler;
use Illuminate\Support\ServiceProvider;

final class ShopifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerHttpClient();
        $this->registerApiClient();
        $this->registerRepository();
        $this->registerWebhookHandlers();
    }

    private function registerHttpClient(): void
    {
        $this->app->bind(HttpClientInterface::class, GuzzleHttpClient::class);
    }

    private function registerApiClient(): void
    {
        $this->app->singleton(ShopifyApiClientInterface::class, function ($app) {
            return new ShopifyApiClient(
                httpClient: $app->make(HttpClientInterface::class),
                shopDomain: config('services.shopify.shop_domain'),
                accessToken: config('services.shopify.access_token'),
                apiVersion: config('services.shopify.api_version', '2024-01'),
            );
        });
    }

    private function registerRepository(): void
    {
        $this->app->bind(
            ProductRepositoryInterface::class,
            EloquentProductRepository::class
        );
    }

    private function registerWebhookHandlers(): void
    {
        $this->app->singleton(WebhookHandlerInterface::class, function ($app) {
            return new CompositeWebhookHandler(
                $app->make(ProductCreatedHandler::class),
                $app->make(ProductUpdatedHandler::class),
            );
        });
    }

    public function boot(): void
    {
        //
    }
}
