<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

use Charlielangridge\LunarMarketplace\Data\EbayChannelConfig;
use Charlielangridge\LunarMarketplace\Data\EbayPriceBreakdown;
use Charlielangridge\LunarMarketplace\Models\Ebay\EbayListing;

interface EbayPriceCalculatorInterface
{
    public function calculate(EbayListing $listing, EbayChannelConfig $channelConfig): EbayPriceBreakdown;
}
