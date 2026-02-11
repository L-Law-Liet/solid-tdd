<?php

declare(strict_types=1);

namespace App\DTOs\Shopify;

final readonly class VariantDTO
{
    public function __construct(
        public ?int $id,
        public ?int $productId,
        public string $title,
        public string $price,
        public ?string $sku,
        public int $inventoryQuantity,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            productId: $data['product_id'] ?? null,
            title: $data['title'] ?? 'Default',
            price: (string) ($data['price'] ?? '0.00'),
            sku: $data['sku'] ?? null,
            inventoryQuantity: (int) ($data['inventory_quantity'] ?? 0),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'title' => $this->title,
            'price' => $this->price,
            'sku' => $this->sku,
            'inventory_quantity' => $this->inventoryQuantity,
        ];

        if ($this->id !== null) {
            $data['id'] = $this->id;
        }

        if ($this->productId !== null) {
            $data['product_id'] = $this->productId;
        }

        return $data;
    }
}
