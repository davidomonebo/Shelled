<?php

namespace App\Services\Gig;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Exception;

class GigAuthService
{
    protected $httpClient;
    protected $baseUrl;
    protected $email;
    protected $password;

    public function __construct()
    {
        $this->httpClient = new \GuzzleHttp\Client();
        $this->baseUrl = config('services.gig.base_url');
        $this->email = config('services.gig.email');
        $this->password = config('services.gig.password');
    }

    /**
     * Get valid authentication token, fetching new one if expired
     */
    public function getToken(): string
    {
        $cacheKey = 'gig_auth_token';

        return Cache::remember(
            $cacheKey,
            config('services.gig.cache_duration', 3600),
            fn() => $this->authenticate()
        );
    }

    /**
     * Perform authentication with GIG API
     */
    protected function authenticate(): string
    {
        try {
            $response = $this->httpClient->post($this->baseUrl . '/login', [
                'json' => [
                    'email' => $this->email,
                    'password' => $this->password
                ],
                'timeout' => 30,
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!$data || !isset($data['token'])) {
                Log::error('GIG Authentication failed: Invalid response', [
                    'response' => $data
                ]);
                throw new Exception('Invalid authentication response from GIG API');
            }

            Log::info('Successfully authenticated with GIG API');
            return $data['token'];
        } catch (\GuzzleHttp\Exception\RequestException $e) {
            $this->handleApiError('Authentication failed', $e);
            return ''; // Will never reach here due to throw
        } catch (Exception $e) {
            Log::error('GIG Authentication error', [
                'error' => $e->getMessage()
            ]);
            throw new Exception('Failed to authenticate with GIG API: ' . $e->getMessage());
        }
    }

    /**
     * Check if current token is expired
     */
    public function isTokenExpired(): bool
    {
        return !Cache::has('gig_auth_token');
    }

    /**
     * Force token refresh
     */
    public function refreshToken(): string
    {
        Cache::forget('gig_auth_token');
        return $this->getToken();
    }

    /**
     * Handle API errors consistently
     */
    protected function handleApiError(string $context, \Exception $e): void
    {
        $response = null;
        $requestUri = null;

        if ($e instanceof \GuzzleHttp\Exception\RequestException) {
            $response = $e->hasResponse() ? json_decode($e->getResponse()->getBody()->getContents(), true) : null;
            $requestUri = $e->getRequest() ? $e->getRequest()->getUri() : null;
        }

        Log::error("GIG API Error - {$context}", [
            'url' => $requestUri,
            'status_code' => $e->getCode(),
            'response' => $response,
            'error' => $e->getMessage()
        ]);

        throw new Exception("{$context}: " . $e->getMessage());
    }
}
