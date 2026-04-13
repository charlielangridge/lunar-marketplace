<?php

namespace Charlielangridge\LunarMarketplace\Data;

readonly class AmazonChannelConfig
{
    /**
     * @param  array<string, mixed>  $feeConfiguration
     */
    public function __construct(
        public string $accountName,
        public string $marketplaceCode,
        public string $marketplaceId,
        public string $region,
        public string $baseUrl,
        public string $sellerId,
        public string $refreshToken,
        public string $lwaClientId,
        public string $lwaClientSecret,
        public string $awsAccessKeyId,
        public string $awsSecretAccessKey,
        public ?string $awsSessionToken,
        public string $currency,
        public array $feeConfiguration,
    ) {}
}
