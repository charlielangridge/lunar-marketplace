<?php

namespace Charlielangridge\LunarMarketplace\Services;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;
use Charlielangridge\LunarMarketplace\Data\AmazonPriceBreakdown;
use Charlielangridge\LunarMarketplace\Data\AmazonSellableData;

class ListingsService
{
    public function __construct(
        private readonly AmazonClient $client,
    ) {}

    public function putListing(
        AmazonChannelConfig $config,
        AmazonSellableData $sellable,
        AmazonPriceBreakdown $priceBreakdown,
    ): array {
        $payload = [
            'productType' => $sellable->productType,
            'requirements' => 'LISTING_OFFER_ONLY',
            'attributes' => array_merge($sellable->listingAttributes, [
                'item_name' => [['value' => $sellable->title]],
                'brand' => [['value' => $sellable->brand]],
                'product_description' => [['value' => $sellable->description]],
                'list_price' => [[
                    'currency' => $priceBreakdown->currency,
                    'value' => number_format($priceBreakdown->amazonMinorAmount / 100, 2, '.', ''),
                ]],
            ]),
        ];

        $response = $this->client->request(
            $config,
            'PUT',
            sprintf('/listings/2021-08-01/items/%s/%s?marketplaceIds=%s', $config->sellerId, $sellable->sellerSku, $config->marketplaceId),
            $payload,
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
            'payload' => $payload,
        ];
    }

    /**
     * @param  array<string, mixed>  $patches
     */
    public function patchListing(AmazonChannelConfig $config, string $sellerSku, array $patches): array
    {
        $response = $this->client->request(
            $config,
            'PATCH',
            sprintf('/listings/2021-08-01/items/%s/%s?marketplaceIds=%s', $config->sellerId, $sellerSku, $config->marketplaceId),
            ['productType' => 'PRODUCT', 'patches' => $patches],
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
        ];
    }
}
