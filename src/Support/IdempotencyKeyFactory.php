<?php

namespace Charlielangridge\LunarMarketplace\Support;

use Charlielangridge\LunarMarketplace\Models\AmazonListing;

class IdempotencyKeyFactory
{
    public function make(AmazonListing $listing, string $eventType): string
    {
        return hash('sha256', implode('|', [
            $listing->channel_account_id,
            $listing->getKey(),
            $listing->seller_sku,
            $eventType,
            $listing->updated_at?->toIso8601String() ?? now()->toIso8601String(),
        ]));
    }
}
