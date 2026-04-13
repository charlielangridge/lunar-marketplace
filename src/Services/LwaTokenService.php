<?php

namespace Charlielangridge\LunarMarketplace\Services;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class LwaTokenService
{
    public function accessToken(AmazonChannelConfig $config): string
    {
        return Cache::remember(
            'amazon-marketplace:lwt:'.$config->sellerId,
            now()->addMinutes(50),
            function () use ($config): string {
                $response = Http::asForm()
                    ->timeout((int) config('lunar-marketplace.http.timeout', 20))
                    ->connectTimeout((int) config('lunar-marketplace.http.connect_timeout', 10))
                    ->post('https://api.amazon.com/auth/o2/token', [
                        'grant_type' => 'refresh_token',
                        'refresh_token' => $config->refreshToken,
                        'client_id' => $config->lwaClientId,
                        'client_secret' => $config->lwaClientSecret,
                    ])
                    ->throw();

                return (string) $response->json('access_token');
            },
        );
    }
}
