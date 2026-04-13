<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

use Charlielangridge\LunarMarketplace\Data\AmazonSellableData;
use Charlielangridge\LunarMarketplace\Models\AmazonListing;

interface AmazonSellableResolverInterface
{
    public function resolve(AmazonListing $listing): AmazonSellableData;
}
