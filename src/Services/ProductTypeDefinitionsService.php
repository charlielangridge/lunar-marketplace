<?php

namespace Charlielangridge\LunarMarketplace\Services;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;

class ProductTypeDefinitionsService
{
    public function __construct(
        private readonly AmazonClient $client,
    ) {}

    public function recommendations(AmazonChannelConfig $config, string $itemName): array
    {
        return $this->client->request(
            $config,
            'GET',
            '/definitions/2020-09-01/productTypes?'.http_build_query([
                'marketplaceIds' => $config->marketplaceId,
                'itemName' => $itemName,
            ]),
        )->json();
    }
}
