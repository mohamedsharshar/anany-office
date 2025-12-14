<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class ZohoCrmService
{
    public function getAccessToken()
    {
        return Cache::remember('zoho_access_token', 3300, function () {
            $response = Http::asForm()->post(
                config('services.zoho.accounts_url') . '/oauth/v2/token',
                [
                    'refresh_token' => config('services.zoho.refresh_token'),
                    'client_id'     => config('services.zoho.client_id'),
                    'client_secret' => config('services.zoho.client_secret'),
                    'grant_type'    => 'refresh_token',
                ]
            );

            if (!$response->successful()) {
                throw new \Exception('Zoho access token error: ' . $response->body());
            }

            return $response->json()['access_token'];
        });
    }

    public function createLead(array $data)
    {
        $token = $this->getAccessToken();

        return Http::withToken($token)
            ->post(config('services.zoho.api_base') . '/crm/v2/Leads', [
                'data' => [
                    [
                        'Last_Name' => $data['name'],
                        'Email'     => $data['email'],
                        'Phone'     => $data['phone'],
                        'Company'   => 'Website Contact',
                        'Description' => $data['message'],
                        'Lead_Source' => 'Website',
                        'Industry' => $data['service_interested_in'] ?? null,
                        'Title' => $data['subject'] ?? null,
                    ]
                ]
            ]);
    }
}
