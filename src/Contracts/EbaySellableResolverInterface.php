<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

use Charlielangridge\LunarMarketplace\Data\EbayPriceBreakdown;
use Charlielangridge\LunarMarketplace\Data\EbaySellableData;
use Charlielangridge\LunarMarketplace\Models\Ebay\EbayListing;

interface EbaySellableResolverInterface
{
    public function resolve(EbayListing $listing, EbayPriceBreakdown $priceBreakdown): EbaySellableData;
}
