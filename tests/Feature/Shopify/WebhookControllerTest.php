<?php

declare(strict_types=1);

namespace Tests\Feature\Shopify;

use App\Contracts\Shopify\WebhookHandlerInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class WebhookControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_rejects_webhook_with_invalid_signature(): void
    {
        $webhookSecret = 'test-webhook-secret';
        config(['services.shopify.webhook_secret' => $webhookSecret]);

        $payload = json_encode(['id' => 123, 'title' => 'Test Product']);

        $response = $this->call(
            'POST',
            '/api/shopify/webhooks/products/create',
            [],
            [],
            [],
            [
                'HTTP_X-Shopify-Hmac-Sha256' => 'invalid-signature',
                'HTTP_X-Shopify-Topic' => 'products/create',
                'HTTP_X-Shopify-Shop-Domain' => 'test-store.myshopify.com',
                'CONTENT_TYPE' => 'application/json',
            ],
            $payload
        );

        $response->assertStatus(401);
        $response->assertJson(['error' => 'Invalid webhook signature']);
    }

    #[Test]
    public function it_accepts_webhook_with_valid_signature(): void
    {
        $webhookSecret = 'test-webhook-secret';
        config(['services.shopify.webhook_secret' => $webhookSecret]);

        $payload = json_encode([
            'id' => 123456789,
            'title' => 'Test Product',
            'handle' => 'test-product',
            'body_html' => '<p>Description</p>',
            'vendor' => 'Test Vendor',
            'product_type' => 'Test Type',
            'status' => 'active',
            'variants' => [],
        ]);

        $signature = base64_encode(hash_hmac('sha256', $payload, $webhookSecret, true));

        $handler = Mockery::mock(WebhookHandlerInterface::class);
        $handler->shouldReceive('supports')
            ->with('products/create')
            ->andReturn(true);
        $handler->shouldReceive('handle')
            ->once()
            ->with('products/create', Mockery::type('array'))
            ->andReturn(true);

        $this->app->instance(WebhookHandlerInterface::class, $handler);

        $response = $this->call(
            'POST',
            '/api/shopify/webhooks/products/create',
            [],
            [],
            [],
            [
                'HTTP_X-Shopify-Hmac-Sha256' => $signature,
                'HTTP_X-Shopify-Topic' => 'products/create',
                'HTTP_X-Shopify-Shop-Domain' => 'test-store.myshopify.com',
                'CONTENT_TYPE' => 'application/json',
            ],
            $payload
        );

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
    }

    #[Test]
    public function it_handles_product_create_webhook(): void
    {
        $webhookSecret = 'test-webhook-secret';
        config(['services.shopify.webhook_secret' => $webhookSecret]);

        $payload = json_encode([
            'id' => 123456789,
            'title' => 'New Product from Webhook',
            'handle' => 'new-product-webhook',
            'body_html' => '<p>Description</p>',
            'vendor' => 'Test Vendor',
            'product_type' => 'Test Type',
            'status' => 'active',
            'variants' => [],
        ]);

        $signature = base64_encode(hash_hmac('sha256', $payload, $webhookSecret, true));

        $response = $this->call(
            'POST',
            '/api/shopify/webhooks/products/create',
            [],
            [],
            [],
            [
                'HTTP_X-Shopify-Hmac-Sha256' => $signature,
                'HTTP_X-Shopify-Topic' => 'products/create',
                'HTTP_X-Shopify-Shop-Domain' => 'test-store.myshopify.com',
                'CONTENT_TYPE' => 'application/json',
            ],
            $payload
        );

        $response->assertStatus(200);
    }

    #[Test]
    public function it_returns_error_for_unknown_topic(): void
    {
        $webhookSecret = 'test-webhook-secret';
        config(['services.shopify.webhook_secret' => $webhookSecret]);

        $payload = json_encode(['id' => 123]);
        $signature = base64_encode(hash_hmac('sha256', $payload, $webhookSecret, true));

        $response = $this->call(
            'POST',
            '/api/shopify/webhooks/unknown/topic',
            [],
            [],
            [],
            [
                'HTTP_X-Shopify-Hmac-Sha256' => $signature,
                'HTTP_X-Shopify-Topic' => 'unknown/topic',
                'HTTP_X-Shopify-Shop-Domain' => 'test-store.myshopify.com',
                'CONTENT_TYPE' => 'application/json',
            ],
            $payload
        );

        $response->assertStatus(422);
        $response->assertJson(['error' => 'Unsupported webhook topic']);
    }
}
