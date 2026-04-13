<?php

namespace Charlielangridge\LunarMarketplace\Data;

readonly class EbayPriceBreakdown
{
    /**
     * @param  array<string, float|int|string>  $components
     */
    public function __construct(
        public int $websiteMinorAmount,
        public int $ebayMinorAmount,
        public int $markupMinorAmount,
        public array $components,
        public string $currency,
    ) {}
}
