<?php

declare(strict_types=1);

namespace App\Services\Shopify\Webhooks;

use App\Contracts\Shopify\ProductRepositoryInterface;
use App\Contracts\Shopify\WebhookHandlerInterface;
use App\DTOs\Shopify\ProductDTO;

final class ProductCreatedHandler implements WebhookHandlerInterface
{
    private const string SUPPORTED_TOPIC = 'products/create';

    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
    ) {}

    public function supports(string $topic): bool
    {
        return $topic === self::SUPPORTED_TOPIC;
    }

    public function handle(string $topic, array $payload): bool
    {
        if (! $this->supports($topic)) {
            return false;
        }

        $productDTO = ProductDTO::fromArray($payload);

        $existing = $this->productRepository->findByShopifyId($productDTO->id);

        if ($existing === null) {
            $this->productRepository->create($productDTO);
        }

        return true;
    }
}
