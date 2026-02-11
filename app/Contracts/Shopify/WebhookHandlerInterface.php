<?php

declare(strict_types=1);

namespace App\Contracts\Shopify;

interface WebhookHandlerInterface
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function handle(string $topic, array $payload): bool;

    public function supports(string $topic): bool;
}
