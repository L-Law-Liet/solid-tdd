<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Contracts\Shopify\WebhookHandlerInterface;
use App\Http\Controllers\Controller;
use App\Services\Shopify\WebhookVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ShopifyWebhookController extends Controller
{
    public function __construct(
        private readonly WebhookHandlerInterface $webhookHandler,
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $signature = $request->header('X-Shopify-Hmac-Sha256', '');
        $topic = $request->header('X-Shopify-Topic', '');
        $payload = $request->getContent();

        $webhookSecret = config('services.shopify.webhook_secret');

        if (empty($webhookSecret)) {
            return response()->json(
                ['error' => 'Webhook secret not configured'],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        $verifier = new WebhookVerifier($webhookSecret);

        if (! $verifier->verify($payload, $signature)) {
            return response()->json(
                ['error' => 'Invalid webhook signature'],
                Response::HTTP_UNAUTHORIZED
            );
        }

        if (! $this->webhookHandler->supports($topic)) {
            return response()->json(
                ['error' => 'Unsupported webhook topic'],
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        $data = json_decode($payload, true) ?? [];

        $success = $this->webhookHandler->handle($topic, $data);

        return response()->json(['success' => $success]);
    }
}
