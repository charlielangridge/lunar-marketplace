<?php

namespace Charlielangridge\LunarMarketplace\Services\Ebay;

use Charlielangridge\LunarMarketplace\Data\EbayChannelConfig;

class EbayOrderService
{
    public function __construct(
        private readonly EbayClient $client,
    ) {}

    public function listOrders(EbayChannelConfig $config): array
    {
        return $this->client
            ->request($config, 'GET', '/sell/fulfillment/v1/order')
            ->json();
    }
}
