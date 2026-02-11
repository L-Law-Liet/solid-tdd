<?php

declare(strict_types=1);

namespace App\Services\Shopify;

use App\Contracts\Shopify\HttpClientInterface;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

final class GuzzleHttpClient implements HttpClientInterface
{
    private Client $client;

    public function __construct(?Client $client = null)
    {
        $this->client = $client ?? new Client([
            'timeout' => 30,
            'connect_timeout' => 10,
        ]);
    }

    public function get(string $url, array $query = [], array $headers = []): array
    {
        try {
            $response = $this->client->get($url, [
                'query' => $query,
                'headers' => $headers,
            ]);

            return json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (GuzzleException $e) {
            throw new \RuntimeException("HTTP GET request failed: {$e->getMessage()}", 0, $e);
        }
    }

    public function post(string $url, array $data = [], array $headers = []): array
    {
        try {
            $response = $this->client->post($url, [
                'json' => $data,
                'headers' => $headers,
            ]);

            return json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (GuzzleException $e) {
            throw new \RuntimeException("HTTP POST request failed: {$e->getMessage()}", 0, $e);
        }
    }

    public function put(string $url, array $data = [], array $headers = []): array
    {
        try {
            $response = $this->client->put($url, [
                'json' => $data,
                'headers' => $headers,
            ]);

            return json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (GuzzleException $e) {
            throw new \RuntimeException("HTTP PUT request failed: {$e->getMessage()}", 0, $e);
        }
    }

    public function delete(string $url, array $headers = []): bool
    {
        try {
            $response = $this->client->delete($url, [
                'headers' => $headers,
            ]);

            return $response->getStatusCode() >= 200 && $response->getStatusCode() < 300;
        } catch (GuzzleException $e) {
            throw new \RuntimeException("HTTP DELETE request failed: {$e->getMessage()}", 0, $e);
        }
    }
}
