<?php

namespace Charlielangridge\LunarMarketplace\Services\Etsy;

use Charlielangridge\LunarMarketplace\Data\EtsyChannelConfig;
use Charlielangridge\LunarMarketplace\Data\EtsySellableData;

class EtsyInventoryService
{
    public function __construct(
        private readonly EtsyClient $client,
    ) {}

    public function updateInventory(EtsyChannelConfig $config, string $listingId, EtsySellableData $sellable): array
    {
        $response = $this->client->request(
            $config,
            'PUT',
            '/v3/application/listings/'.$listingId.'/inventory',
            $sellable->inventoryPayload,
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
            'payload' => $sellable->inventoryPayload,
        ];
    }
}
