<?php

namespace Charlielangridge\LunarMarketplace\Data;

use Charlielangridge\LunarMarketplace\Enums\AmazonCustomizationMode;

readonly class AmazonSellableData
{
    /**
     * @param  array<int, array{name:string,handle:string,value:string}>  $attributes
     * @param  array<int, string>  $imageUrls
     * @param  array<string, mixed>  $listingAttributes
     * @param  array<string, mixed>  $inventory
     */
    public function __construct(
        public string $sellerSku,
        public string $title,
        public string $description,
        public string $productType,
        public string $brand,
        public AmazonCustomizationMode $customizationMode,
        public array $attributes,
        public array $imageUrls,
        public array $listingAttributes,
        public array $inventory,
    ) {}
}
