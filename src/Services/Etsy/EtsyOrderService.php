<?php

namespace Charlielangridge\LunarMarketplace\Services\Etsy;

use Charlielangridge\LunarMarketplace\Data\EtsyChannelConfig;

class EtsyOrderService
{
    public function __construct(
        private readonly EtsyClient $client,
    ) {}

    public function listReceipts(EtsyChannelConfig $config): array
    {
        return $this->client
            ->request($config, 'GET', '/v3/application/shops/'.$config->shopId.'/receipts')
            ->json();
    }
}
