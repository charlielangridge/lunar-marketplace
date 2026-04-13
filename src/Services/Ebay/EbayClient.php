<?php

namespace Charlielangridge\LunarMarketplace\Services\Ebay;

use Charlielangridge\LunarMarketplace\Data\EbayChannelConfig;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class EbayClient
{
    public function __construct(
        private readonly EbayOAuthService $oauthService,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function request(EbayChannelConfig $config, string $method, string $uri, array $payload = []): Response
    {
        return Http::withToken($this->oauthService->accessToken($config))
            ->acceptJson()
            ->timeout((int) config('lunar-marketplace.http.timeout', 20))
            ->connectTimeout((int) config('lunar-marketplace.http.connect_timeout', 10))
            ->retry(
                (int) config('lunar-marketplace.http.retry_times', 3),
                fn (int $attempt): int => $attempt * 250,
            )
            ->send($method, rtrim($config->baseUrl, '/').$uri, [
                'json' => $payload === [] ? null : $payload,
            ]);
    }
}
