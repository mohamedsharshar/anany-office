<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class ZohoCRMService
{
    protected $clientId;
    protected $clientSecret;
    protected $redirectUri;
    protected $accountsUrl;
    protected $apiUrl;

    public function __construct()
    {
        $this->clientId = config('services.zoho.client_id');
        $this->clientSecret = config('services.zoho.client_secret');
        $this->redirectUri = config('services.zoho.redirect_uri');
        $this->accountsUrl = config('services.zoho.accounts_url', 'https://accounts.zoho.sa');
        $this->apiUrl = config('services.zoho.api_url', 'https://www.zohoapis.sa');
    }

    /**
     * Get OAuth authorization URL
     */
    public function getAuthorizationUrl(): string
    {
        $params = http_build_query([
            'scope' => 'ZohoCRM.modules.ALL,ZohoCRM.settings.ALL,ZohoCRM.org.READ',
            'client_id' => $this->clientId,
            'response_type' => 'code',
            'access_type' => 'offline',
            'redirect_uri' => $this->redirectUri,
            'prompt' => 'consent',
        ]);

        return "{$this->accountsUrl}/oauth/v2/auth?{$params}";
    }

    /**
     * Exchange authorization code for tokens
     */
    public function getTokensFromCode(string $code): ?array
    {
        try {
            Log::info('Zoho: Exchanging code for tokens', [
                'client_id' => $this->clientId,
                'redirect_uri' => $this->redirectUri,
                'accounts_url' => $this->accountsUrl,
            ]);

            $response = Http::asForm()->post("{$this->accountsUrl}/oauth/v2/token", [
                'grant_type' => 'authorization_code',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'redirect_uri' => $this->redirectUri,
                'code' => $code,
            ]);

            Log::info('Zoho Token Response', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['refresh_token'])) {
                    $this->storeRefreshToken($data['refresh_token']);
                    Log::info('Zoho: Refresh token saved');
                }
                
                if (isset($data['access_token'])) {
                    Cache::put('zoho_access_token', $data['access_token'], now()->addSeconds($data['expires_in'] ?? 3600));
                    Log::info('Zoho: Access token cached');
                }
                
                return $data;
            }

            Log::error('Zoho OAuth Error', ['status' => $response->status(), 'response' => $response->json()]);
        } catch (Throwable $exception) {
            Log::error('Zoho OAuth connection error', [
                'message' => $exception->getMessage(),
            ]);
        }
        return null;
    }

    /**
     * Get access token (refresh if needed)
     */
    public function getAccessToken(): ?string
    {
        // Always try to get fresh token using refresh token
        $refreshToken = $this->getRefreshToken();
        if (!$refreshToken) {
            Log::error('Zoho: No refresh token available');
            return null;
        }

        try {
            Log::info('Zoho: Refreshing access token');

            $response = Http::asForm()->post("{$this->accountsUrl}/oauth/v2/token", [
                'grant_type' => 'refresh_token',
                'client_id' => $this->clientId,
                'client_secret' => $this->clientSecret,
                'refresh_token' => $refreshToken,
            ]);

            Log::info('Zoho Refresh Response', [
                'status' => $response->status(),
                'body' => $response->json()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $accessToken = $data['access_token'] ?? null;
                
                if ($accessToken) {
                    Log::info('Zoho: Got new access token');
                    return $accessToken;
                }
            }

            Log::error('Zoho Token Refresh Error', ['response' => $response->json()]);
        } catch (Throwable $exception) {
            Log::error('Zoho token refresh connection error', [
                'message' => $exception->getMessage(),
            ]);
        }
        return null;
    }

    /**
     * Create a contact in Zoho CRM
     */
    public function createContact(array $data): ?array
    {
        $accessToken = $this->getAccessToken();
        if (!$accessToken) {
            Log::error('Zoho: No access token available');
            return null;
        }

        // Split name into first and last
        $nameParts = explode(' ', $data['name'] ?? 'Unknown', 2);
        $firstName = $nameParts[0] ?? '';
        $lastName = $nameParts[1] ?? $nameParts[0] ?? 'Contact';

        // Build description with all details
        $description = "";
        
        // Add source
        if (!empty($data['source'])) {
            $description .= "Source: " . $data['source'] . "\n";
            $description .= "--------------------\n";
        }
        
        // Add company if exists
        if (!empty($data['company'])) {
            $description .= "Company: " . $data['company'] . "\n";
        }
        
        // Add service type if exists
        if (!empty($data['service_type'])) {
            $description .= "Service: " . $data['service_type'] . "\n";
        }
        
        // Add subject if exists
        if (!empty($data['subject'])) {
            $description .= "Subject: " . $data['subject'] . "\n";
        }
        
        // Add message
        if (!empty($data['message'])) {
            $description .= "\nMessage:\n" . $data['message'] . "\n";
        }
        
        // Add file URL if exists
        if (!empty($data['file_url'])) {
            $description .= "\nAttached File: " . $data['file_url'] . "\n";
        }

        $contactData = [
            'data' => [
                [
                    'First_Name' => $firstName,
                    'Last_Name' => $lastName,
                    'Email' => $data['email'] ?? '',
                    'Phone' => $data['phone'] ?? '',
                    'Description' => $description,
                    'Lead_Source' => $data['source'] ?? 'Website',
                ]
            ]
        ];

        Log::info('Zoho: Creating contact', [
            'url' => "{$this->apiUrl}/crm/v2/Contacts",
            'data' => $contactData,
        ]);

        // Use v2 API with X-CRM-ORG header
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Zoho-oauthtoken ' . $accessToken,
                'X-CRM-ORG' => config('services.zoho.org_id', '906889634'),
            ])->post("{$this->apiUrl}/crm/v2/Contacts", $contactData);

            Log::info('Zoho API Response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if ($response->status() === 201) {
                $json = $response->json();
                if (isset($json['data'][0]['code']) && $json['data'][0]['code'] === 'SUCCESS') {
                    Log::info('Zoho Contact Created Successfully', ['id' => $json['data'][0]['details']['id'] ?? null]);
                    return $json;
                }
            }

            Log::error('Zoho Create Contact Error', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
        } catch (Throwable $exception) {
            Log::error('Zoho create contact connection error', [
                'message' => $exception->getMessage(),
            ]);
        }
        return null;
    }

    /**
     * Store refresh token
     */
    protected function storeRefreshToken(string $token): void
    {
        file_put_contents(storage_path('app/zoho_refresh_token.txt'), $token);
    }

    /**
     * Get stored refresh token
     */
    protected function getRefreshToken(): ?string
    {
        $path = storage_path('app/zoho_refresh_token.txt');
        if (file_exists($path)) {
            return trim(file_get_contents($path));
        }
        return null;
    }

    /**
     * Check if Zoho is connected
     */
    public function isConnected(): bool
    {
        return $this->getRefreshToken() !== null;
    }
}
