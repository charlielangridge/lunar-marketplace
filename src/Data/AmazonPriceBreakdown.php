<?php

namespace Charlielangridge\LunarMarketplace\Data;

readonly class AmazonPriceBreakdown
{
    /**
     * @param  array<string, float|int|string>  $components
     */
    public function __construct(
        public int $websiteMinorAmount,
        public int $amazonMinorAmount,
        public int $markupMinorAmount,
        public array $components,
        public string $currency,
    ) {}
}
