<?php

namespace Charlielangridge\LunarMarketplace\Services\Ebay;

use Charlielangridge\LunarMarketplace\Data\EbayChannelConfig;
use Charlielangridge\LunarMarketplace\Data\EbaySellableData;

class EbayOfferService
{
    public function __construct(
        private readonly EbayClient $client,
    ) {}

    public function createOffer(EbayChannelConfig $config, EbaySellableData $sellable): array
    {
        $response = $this->client->request(
            $config,
            'POST',
            '/sell/inventory/v1/offer',
            $sellable->offerPayload,
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
            'payload' => $sellable->offerPayload,
        ];
    }

    public function publishOffer(EbayChannelConfig $config, string $offerId): array
    {
        $response = $this->client->request(
            $config,
            'POST',
            '/sell/inventory/v1/offer/'.$offerId.'/publish',
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
        ];
    }
}
