<?php

namespace Charlielangridge\LunarMarketplace\Services\Ebay;

use Charlielangridge\LunarMarketplace\Data\EbayChannelConfig;
use Charlielangridge\LunarMarketplace\Data\EbaySellableData;

class EbayInventoryService
{
    public function __construct(
        private readonly EbayClient $client,
    ) {}

    public function createOrReplaceInventoryItem(EbayChannelConfig $config, EbaySellableData $sellable): array
    {
        $response = $this->client->request(
            $config,
            'PUT',
            '/sell/inventory/v1/inventory_item/'.$sellable->sku,
            $sellable->inventoryPayload,
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
            'payload' => $sellable->inventoryPayload,
        ];
    }
}
