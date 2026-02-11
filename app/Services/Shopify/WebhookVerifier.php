<?php

declare(strict_types=1);

namespace App\Services\Shopify;

final class WebhookVerifier
{
    public function __construct(
        private readonly string $webhookSecret,
    ) {}

    public function verify(string $payload, string $signature): bool
    {
        $expectedSignature = base64_encode(
            hash_hmac('sha256', $payload, $this->webhookSecret, true)
        );

        return hash_equals($expectedSignature, $signature);
    }
}
