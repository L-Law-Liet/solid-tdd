<?php

declare(strict_types=1);

namespace App\DTOs\Shopify;

final readonly class SyncResultDTO
{
    /**
     * @param  string[]  $errors
     */
    public function __construct(
        public int $created,
        public int $updated,
        public int $failed,
        public array $errors = [],
    ) {}

    public function total(): int
    {
        return $this->created + $this->updated + $this->failed;
    }

    public function isSuccessful(): bool
    {
        return $this->failed === 0;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'created' => $this->created,
            'updated' => $this->updated,
            'failed' => $this->failed,
            'total' => $this->total(),
            'successful' => $this->isSuccessful(),
            'errors' => $this->errors,
        ];
    }
}
