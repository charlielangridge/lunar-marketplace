<?php

namespace Charlielangridge\LunarMarketplace\Services\Etsy;

use Charlielangridge\LunarMarketplace\Data\EtsyChannelConfig;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class EtsyOAuthService
{
    public function accessToken(EtsyChannelConfig $config): string
    {
        return Cache::remember(
            'etsy-marketplace:oauth:'.$config->accountName,
            now()->addMinutes(100),
            function () use ($config): string {
                $response = Http::asForm()
                    ->withBasicAuth($config->clientId, $config->clientSecret)
                    ->timeout((int) config('lunar-marketplace.http.timeout', 20))
                    ->connectTimeout((int) config('lunar-marketplace.http.connect_timeout', 10))
                    ->post('https://api.etsy.com/v3/public/oauth/token', [
                        'grant_type' => 'refresh_token',
                        'refresh_token' => $config->refreshToken,
                    ])
                    ->throw();

                return (string) $response->json('access_token');
            },
        );
    }
}
