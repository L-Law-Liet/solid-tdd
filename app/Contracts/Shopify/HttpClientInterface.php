<?php

declare(strict_types=1);

namespace App\Contracts\Shopify;

interface HttpClientInterface
{
    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function get(string $url, array $query = [], array $headers = []): array;

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function post(string $url, array $data = [], array $headers = []): array;

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function put(string $url, array $data = [], array $headers = []): array;

    /**
     * @param  array<string, string>  $headers
     */
    public function delete(string $url, array $headers = []): bool;
}
