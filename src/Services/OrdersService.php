<?php

namespace Charlielangridge\LunarMarketplace\Services;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;

class OrdersService
{
    public function __construct(
        private readonly AmazonClient $client,
    ) {}

    /**
     * @param  array<string, scalar>  $query
     */
    public function listOrders(AmazonChannelConfig $config, array $query): array
    {
        $query['MarketplaceIds'] = $config->marketplaceId;
        $response = $this->client->request(
            $config,
            'GET',
            '/orders/v0/orders?'.http_build_query($query),
        );

        return $response->json();
    }
}
