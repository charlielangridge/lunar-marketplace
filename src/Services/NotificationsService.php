<?php

namespace Charlielangridge\LunarMarketplace\Services;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;

class NotificationsService
{
    public function __construct(
        private readonly AmazonClient $client,
    ) {}

    public function listSubscriptions(AmazonChannelConfig $config): array
    {
        return $this->client
            ->request($config, 'GET', '/notifications/v1/subscriptions')
            ->json();
    }
}
