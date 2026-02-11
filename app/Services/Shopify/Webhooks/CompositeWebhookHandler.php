<?php

declare(strict_types=1);

namespace App\Services\Shopify\Webhooks;

use App\Contracts\Shopify\WebhookHandlerInterface;

final class CompositeWebhookHandler implements WebhookHandlerInterface
{
    /**
     * @var WebhookHandlerInterface[]
     */
    private array $handlers;

    public function __construct(WebhookHandlerInterface ...$handlers)
    {
        $this->handlers = $handlers;
    }

    public function supports(string $topic): bool
    {
        foreach ($this->handlers as $handler) {
            if ($handler->supports($topic)) {
                return true;
            }
        }

        return false;
    }

    public function handle(string $topic, array $payload): bool
    {
        foreach ($this->handlers as $handler) {
            if ($handler->supports($topic)) {
                return $handler->handle($topic, $payload);
            }
        }

        return false;
    }
}
