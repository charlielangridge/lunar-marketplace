<?php

namespace Charlielangridge\LunarMarketplace\Services;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;
use Charlielangridge\LunarMarketplace\Support\AmazonRequestSigner;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class AmazonClient
{
    public function __construct(
        private readonly LwaTokenService $lwaTokenService,
        private readonly AmazonRequestSigner $requestSigner,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function request(AmazonChannelConfig $config, string $method, string $uri, array $payload = []): Response
    {
        $token = $this->lwaTokenService->accessToken($config);
        $json = $payload === [] ? '' : json_encode($payload, JSON_THROW_ON_ERROR);
        $headers = [
            'content-type' => 'application/json',
            'x-amz-access-token' => $token,
            'user-agent' => (string) config('lunar-marketplace.http.user_agent'),
        ];

        if ($config->awsSessionToken) {
            $headers['x-amz-security-token'] = $config->awsSessionToken;
        }

        $signedHeaders = $this->requestSigner->sign(
            config: $config,
            method: $method,
            uri: $uri,
            headers: $headers,
            payload: $json,
            timestamp: new \DateTimeImmutable('now', new \DateTimeZone('UTC')),
        );

        return Http::withHeaders($signedHeaders)
            ->timeout((int) config('lunar-marketplace.http.timeout', 20))
            ->connectTimeout((int) config('lunar-marketplace.http.connect_timeout', 10))
            ->retry(
                (int) config('lunar-marketplace.http.retry_times', 3),
                fn (int $attempt): int => $attempt * 250,
            )
            ->send($method, rtrim($config->baseUrl, '/').$uri, [
                'body' => $json,
            ]);
    }
}
