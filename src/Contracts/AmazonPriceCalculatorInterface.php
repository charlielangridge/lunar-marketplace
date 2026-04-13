<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;
use Charlielangridge\LunarMarketplace\Data\AmazonPriceBreakdown;
use Charlielangridge\LunarMarketplace\Models\AmazonListing;

interface AmazonPriceCalculatorInterface
{
    public function calculate(AmazonListing $listing, AmazonChannelConfig $channelConfig): AmazonPriceBreakdown;
}
