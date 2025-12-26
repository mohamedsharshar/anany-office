<?php

namespace App\Http\Controllers;

use App\Services\ZohoCRMService;
use Illuminate\Http\Request;

class ZohoController extends Controller
{
    protected $zohoService;

    public function __construct(ZohoCRMService $zohoService)
    {
        $this->zohoService = $zohoService;
    }

    /**
     * Redirect to Zoho OAuth
     */
    public function redirect()
    {
        return redirect($this->zohoService->getAuthorizationUrl());
    }

    /**
     * Handle OAuth callback
     */
    public function callback(Request $request)
    {
        $code = $request->get('code');
        
        \Log::info('Zoho Callback', ['code' => $code ? 'received' : 'missing', 'all_params' => $request->all()]);
        
        if (!$code) {
            \Log::error('Zoho Callback: No code received');
            return redirect()->route('home')->with('error', 'Authorization failed - no code received');
        }

        $tokens = $this->zohoService->getTokensFromCode($code);
        
        \Log::info('Zoho Tokens Response', ['tokens' => $tokens]);

        if ($tokens && isset($tokens['refresh_token'])) {
            return redirect()->route('home')->with('success', 'Zoho CRM connected successfully!');
        }

        if ($tokens && isset($tokens['access_token'])) {
            return redirect()->route('home')->with('success', 'Zoho CRM connected (access token only)!');
        }

        return redirect()->route('home')->with('error', 'Failed to connect to Zoho CRM - check logs');
    }

    /**
     * Check connection status
     */
    public function status()
    {
        return response()->json([
            'connected' => $this->zohoService->isConnected()
        ]);
    }
}
