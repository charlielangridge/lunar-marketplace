<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

use Charlielangridge\LunarMarketplace\Data\EtsyPriceBreakdown;
use Charlielangridge\LunarMarketplace\Data\EtsySellableData;
use Charlielangridge\LunarMarketplace\Models\Etsy\EtsyListing;

interface EtsySellableResolverInterface
{
    public function resolve(EtsyListing $listing, EtsyPriceBreakdown $priceBreakdown): EtsySellableData;
}
