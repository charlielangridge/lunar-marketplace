<?php

namespace Charlielangridge\LunarMarketplace\Data;

readonly class EbaySellableData
{
    /**
     * @param  array<string, mixed>  $inventoryPayload
     * @param  array<string, mixed>  $offerPayload
     */
    public function __construct(
        public string $sku,
        public array $inventoryPayload,
        public array $offerPayload,
    ) {}
}
