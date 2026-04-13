<?php

namespace Charlielangridge\LunarMarketplace\Data;

readonly class EbayChannelConfig
{
    /**
     * @param  array<string, mixed>  $feeConfiguration
     */
    public function __construct(
        public string $accountName,
        public string $marketplaceCode,
        public string $marketplaceId,
        public string $baseUrl,
        public string $clientId,
        public string $clientSecret,
        public string $refreshToken,
        public string $merchantLocationKey,
        public string $currency,
        public array $feeConfiguration,
    ) {}
}
