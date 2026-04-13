<?php

namespace Charlielangridge\LunarMarketplace\Jobs\Ebay;

use Charlielangridge\LunarMarketplace\Contracts\EbayPriceCalculatorInterface;
use Charlielangridge\LunarMarketplace\Contracts\EbaySellableResolverInterface;
use Charlielangridge\LunarMarketplace\Models\Ebay\EbayListing;
use Charlielangridge\LunarMarketplace\Models\Ebay\EbaySyncEvent;
use Charlielangridge\LunarMarketplace\Services\Ebay\EbayInventoryService;
use Charlielangridge\LunarMarketplace\Services\Ebay\EbayOfferService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncEbayListingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public int $listingId,
    ) {}

    public function handle(
        EbayInventoryService $inventoryService,
        EbayOfferService $offerService,
        EbaySellableResolverInterface $sellableResolver,
        EbayPriceCalculatorInterface $priceCalculator,
    ): void {
        $listing = EbayListing::query()->with(['channelAccount', 'owner'])->findOrFail($this->listingId);
        $config = $listing->channelAccount->toConfig();
        $sellable = $sellableResolver->resolve($listing, $priceCalculator->calculate($listing, $config));

        $inventoryResult = $inventoryService->createOrReplaceInventoryItem($config, $sellable);
        $offerResult = $offerService->createOffer($config, $sellable);
        $offerId = (string) data_get($offerResult, 'body.offerId', '');
        $publishResult = $offerId !== '' ? $offerService->publishOffer($config, $offerId) : ['status' => 422, 'body' => []];

        $listing->forceFill([
            'offer_id' => $offerId !== '' ? $offerId : $listing->offer_id,
            'listing_id' => data_get($publishResult, 'body.listingId', $listing->listing_id),
            'status' => $publishResult['status'] < 300 ? 'listed' : 'failed',
            'sync_status' => $publishResult['status'] < 300 ? 'synced' : 'failed',
            'last_synced_at' => now(),
            'last_error' => $publishResult['status'] < 300 ? null : json_encode($publishResult['body']),
            'last_payload' => [
                'inventory' => $inventoryResult['payload'],
                'offer' => $offerResult['payload'],
            ],
            'last_remote_response' => [
                'inventory' => $inventoryResult['body'],
                'offer' => $offerResult['body'],
                'publish' => $publishResult['body'],
            ],
        ])->save();

        EbaySyncEvent::query()->create([
            'channel_account_id' => $listing->channel_account_id,
            'listing_id' => $listing->getKey(),
            'event_type' => 'listing_sync',
            'status' => $listing->sync_status,
            'request_payload' => $listing->last_payload,
            'response_payload' => $listing->last_remote_response,
            'error_message' => $listing->last_error,
            'processed_at' => now(),
        ]);
    }
}
