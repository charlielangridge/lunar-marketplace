<?php

namespace Charlielangridge\LunarMarketplace\Services\Ebay;

use Charlielangridge\LunarMarketplace\Data\EbayChannelConfig;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class EbayOAuthService
{
    public function accessToken(EbayChannelConfig $config): string
    {
        return Cache::remember(
            'ebay-marketplace:oauth:'.$config->accountName,
            now()->addMinutes(100),
            function () use ($config): string {
                $response = Http::asForm()
                    ->withBasicAuth($config->clientId, $config->clientSecret)
                    ->timeout((int) config('lunar-marketplace.http.timeout', 20))
                    ->connectTimeout((int) config('lunar-marketplace.http.connect_timeout', 10))
                    ->post('https://api.ebay.com/identity/v1/oauth2/token', [
                        'grant_type' => 'refresh_token',
                        'refresh_token' => $config->refreshToken,
                        'scope' => implode(' ', [
                            'https://api.ebay.com/oauth/api_scope',
                            'https://api.ebay.com/oauth/api_scope/sell.inventory',
                            'https://api.ebay.com/oauth/api_scope/sell.account',
                            'https://api.ebay.com/oauth/api_scope/sell.fulfillment',
                        ]),
                    ])
                    ->throw();

                return (string) $response->json('access_token');
            },
        );
    }
}
