<?php

namespace Charlielangridge\LunarMarketplace\Data;

readonly class EtsySellableData
{
    /**
     * @param  array<string, mixed>  $listingPayload
     * @param  array<string, mixed>  $inventoryPayload
     * @param  array<int, string>  $imageUrls
     */
    public function __construct(
        public string $sku,
        public array $listingPayload,
        public array $inventoryPayload,
        public array $imageUrls,
    ) {}
}
