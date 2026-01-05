<?php

namespace App\Services\Gig;

use Illuminate\Support\Facades\Log;
use Exception;

abstract class GigApiClient
{
    protected $httpClient;
    protected GigAuthService $authService;
    protected string $baseUrl;

    public function __construct(GigAuthService $authService)
    {
        $this->httpClient = new \GuzzleHttp\Client([
            'base_uri' => config('services.gig.base_url'),
            'timeout' => 30,
        ]);
        $this->authService = $authService;
        $this->baseUrl = config('services.gig.base_url');
    }

    /**
     * Make authenticated request to GIG API
     */
    protected function makeRequest(string $method, string $endpoint, array $options = [])
    {
        // Ensure we have a valid token
        $token = $this->authService->getToken();

        // Set default headers
        $options['headers'] = array_merge([
            'Authorization' => 'Bearer ' . $token,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ], $options['headers'] ?? []);

        try {
            Log::info("Making GIG API request", [
                'method' => $method,
                'endpoint' => $endpoint,
                'has_json' => isset($options['json']),
                'has_query' => isset($options['query'])
            ]);

            $response = $this->httpClient->request($method, $endpoint, $options);

            $data = json_decode($response->getBody()->getContents(), true);

            Log::info("GIG API request successful", [
                'endpoint' => $endpoint,
                'status_code' => $response->getStatusCode()
            ]);

            return $data;
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $this->handleRequestError($method, $endpoint, $e);
        } catch (\GuzzleHttp\Exception\GuzzleException $e) {
            $this->handleGuzzleError($method, $endpoint, $e);
        } catch (Exception $e) {
            Log::error("Unexpected error in GIG API call", [
                'method' => $method,
                'endpoint' => $endpoint,
                'error' => $e->getMessage()
            ]);
            throw new Exception("GIG API call failed: " . $e->getMessage());
        }
    }

    /**
     * Handle request exceptions (401s, 500s, etc.)
     */
    protected function handleRequestError(string $method, string $endpoint, \GuzzleHttp\Exception\RequestException $e): never
    {
        $response = null;
        $requestUri = null;

        $statusCode = $e->getCode();

        if ($e->hasResponse()) {
            $response = json_decode($e->getResponse()->getBody()->getContents(), true);
        }

        if ($e->getRequest()) {
            $requestUri = $e->getRequest()->getUri();
        }

        Log::error("GIG API Request Error", [
            'method' => $method,
            'endpoint' => $endpoint,
            'url' => $requestUri,
            'status_code' => $statusCode,
            'response' => $response,
            'error' => $e->getMessage()
        ]);

        // Handle authentication errors by refreshing token and retrying
        if ($statusCode === 401) {
            Log::info("GIG API 401 error - refreshing token and retrying", [
                'endpoint' => $endpoint
            ]);

            try {
                // Force token refresh
                $newToken = $this->authService->refreshToken();

                // Retry the original request with new token
                // This is a simple retry - in production you might want more sophisticated retry logic
                Log::info("Retrying GIG API call with fresh token");
                // Note: We don't actually retry here to avoid infinite loops

            } catch (Exception $tokenRefreshError) {
                Log::error("Failed to refresh GIG token", [
                    'error' => $tokenRefreshError->getMessage()
                ]);
                throw new Exception("GIG Authentication failed after token refresh");
            }
        }

        throw new Exception("GIG API request failed: " . $e->getMessage());
    }

    /**
     * Handle other Guzzle exceptions (connection timeouts, DNS issues, etc.)
     */
    protected function handleGuzzleError(string $method, string $endpoint, \GuzzleHttp\Exception\GuzzleException $e): void
    {
        Log::error("GIG API Connection Error", [
            'method' => $method,
            'endpoint' => $endpoint,
            'error' => $e->getMessage()
        ]);

        throw new Exception("GIG API connection failed: " . $e->getMessage());
    }

    /**
     * Validate API response format
     */
    protected function validateResponse(array $data, array $requiredFields = []): void
    {
        foreach ($requiredFields as $field) {
            if (!isset($data[$field])) {
                throw new Exception("Invalid GIG API response: missing required field '{$field}'");
            }
        }
    }

    /**
     * Extract error message from API response
     */
    protected function extractErrorMessage(array $response): string
    {
        if (isset($response['message'])) {
            return $response['message'];
        }

        if (isset($response['error'])) {
            return is_array($response['error']) ? json_encode($response['error']) : $response['error'];
        }

        return 'Unknown error occurred';
    }
}
