<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

use Charlielangridge\LunarMarketplace\Data\EtsyChannelConfig;
use Charlielangridge\LunarMarketplace\Data\EtsyPriceBreakdown;
use Charlielangridge\LunarMarketplace\Models\Etsy\EtsyListing;

interface EtsyPriceCalculatorInterface
{
    public function calculate(EtsyListing $listing, EtsyChannelConfig $channelConfig): EtsyPriceBreakdown;
}
