<?php

namespace Charlielangridge\LunarMarketplace\Services;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;

class FeedsService
{
    public function __construct(
        private readonly AmazonClient $client,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function createFeed(AmazonChannelConfig $config, array $payload): array
    {
        $response = $this->client->request($config, 'POST', '/feeds/2021-06-30/feeds', $payload);

        return [
            'status' => $response->status(),
            'body' => $response->json(),
        ];
    }
}
