<?php

namespace Charlielangridge\LunarMarketplace\Services\Etsy;

use Charlielangridge\LunarMarketplace\Data\EtsyChannelConfig;
use Charlielangridge\LunarMarketplace\Data\EtsySellableData;

class EtsyListingService
{
    public function __construct(
        private readonly EtsyClient $client,
    ) {}

    public function createOrUpdateListing(EtsyChannelConfig $config, EtsySellableData $sellable, ?string $listingId = null): array
    {
        $uri = $listingId
            ? '/v3/application/shops/'.$config->shopId.'/listings/'.$listingId
            : '/v3/application/shops/'.$config->shopId.'/listings';

        $response = $this->client->request(
            $config,
            $listingId ? 'PATCH' : 'POST',
            $uri,
            $sellable->listingPayload,
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
            'payload' => $sellable->listingPayload,
        ];
    }

    public function uploadImage(EtsyChannelConfig $config, string $listingId, string $imageUrl, int $rank): array
    {
        $payload = [
            'image_url' => $imageUrl,
            'rank' => $rank,
        ];

        $response = $this->client->request(
            $config,
            'POST',
            '/v3/application/shops/'.$config->shopId.'/listings/'.$listingId.'/images',
            $payload,
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
            'payload' => $payload,
        ];
    }
}
