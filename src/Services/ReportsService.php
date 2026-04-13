<?php

namespace Charlielangridge\LunarMarketplace\Services;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;

class ReportsService
{
    public function __construct(
        private readonly AmazonClient $client,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function createReport(AmazonChannelConfig $config, array $payload): array
    {
        return $this->client
            ->request($config, 'POST', '/reports/2021-06-30/reports', $payload)
            ->json();
    }
}
