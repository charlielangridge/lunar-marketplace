<?php

namespace Charlielangridge\LunarMarketplace\Data;

readonly class EtsyChannelConfig
{
    /**
     * @param  array<string, mixed>  $feeConfiguration
     */
    public function __construct(
        public string $accountName,
        public string $marketplaceCode,
        public string $baseUrl,
        public string $shopId,
        public string $clientId,
        public string $clientSecret,
        public string $refreshToken,
        public string $apiKey,
        public string $currency,
        public array $feeConfiguration,
    ) {}
}
