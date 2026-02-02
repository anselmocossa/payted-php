<?php

declare(strict_types=1);

namespace Payted;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use Payted\Exceptions\ApiException;
use Payted\Exceptions\AuthenticationException;
use Payted\Exceptions\RateLimitException;
use Payted\Exceptions\ValidationException;
use Payted\Resources\Checkout;
use Payted\Resources\Debit;

/**
 * Payted API Client
 *
 * HTTP client wrapper for interacting with the Payted API.
 */
class PaytedClient
{
    private Client $http;
    private string $baseUrl;
    private string $apiToken;
    private int $timeout;

    /**
     * Create a new Payted client.
     *
     * @param string $apiToken Your Payted API token
     * @param array<string, mixed> $options Configuration options
     */
    public function __construct(string $apiToken, array $options = [])
    {
        $this->apiToken = $apiToken;
        $this->baseUrl = rtrim($options['base_url'] ?? 'https://pay.ted.co.mz/api', '/');
        $this->timeout = $options['timeout'] ?? 30;

        $this->http = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => $this->timeout,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
                'User-Agent' => 'Payted-PHP/' . Payted::VERSION,
            ],
        ]);
    }

    /**
     * Access checkout operations (redirect flow).
     *
     * @return Checkout
     */
    public function checkout(): Checkout
    {
        return new Checkout($this);
    }

    /**
     * Access direct debit operations (synchronous flow).
     *
     * @return Debit
     */
    public function debit(): Debit
    {
        return new Debit($this);
    }

    /**
     * Make a GET request to the API.
     *
     * @param string $uri
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     * @throws ApiException
     */
    public function get(string $uri, array $query = []): array
    {
        return $this->request('GET', $uri, ['query' => $query]);
    }

    /**
     * Make a POST request to the API.
     *
     * @param string $uri
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     * @throws ApiException
     */
    public function post(string $uri, array $data = []): array
    {
        return $this->request('POST', $uri, ['json' => $data]);
    }

    /**
     * Make an HTTP request to the API.
     *
     * @param string $method
     * @param string $uri
     * @param array<string, mixed> $options
     * @return array<string, mixed>
     * @throws ApiException
     */
    private function request(string $method, string $uri, array $options = []): array
    {
        try {
            $response = $this->http->request($method, $uri, $options);
            $body = (string) $response->getBody();

            return json_decode($body, true) ?? [];
        } catch (RequestException $e) {
            $this->handleRequestException($e);
        } catch (GuzzleException $e) {
            throw new ApiException('HTTP request failed: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Handle HTTP request exceptions.
     *
     * @param RequestException $e
     * @throws ApiException
     */
    private function handleRequestException(RequestException $e): never
    {
        $response = $e->getResponse();

        if ($response === null) {
            throw new ApiException('Network error: ' . $e->getMessage(), 0, $e);
        }

        $statusCode = $response->getStatusCode();
        $body = json_decode((string) $response->getBody(), true) ?? [];
        $message = $body['message'] ?? $body['error'] ?? 'Unknown error';

        match ($statusCode) {
            401 => throw new AuthenticationException($message),
            422 => throw new ValidationException($message, $body['errors'] ?? []),
            429 => throw new RateLimitException(
                $message,
                (int) ($response->getHeader('Retry-After')[0] ?? 60)
            ),
            default => throw new ApiException($message, $statusCode),
        };
    }

    /**
     * Get the base URL.
     *
     * @return string
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }
}
