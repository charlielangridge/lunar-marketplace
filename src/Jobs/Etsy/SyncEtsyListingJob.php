<?php

namespace Charlielangridge\LunarMarketplace\Jobs\Etsy;

use Charlielangridge\LunarMarketplace\Contracts\EtsyPriceCalculatorInterface;
use Charlielangridge\LunarMarketplace\Contracts\EtsySellableResolverInterface;
use Charlielangridge\LunarMarketplace\Models\Etsy\EtsyListing;
use Charlielangridge\LunarMarketplace\Models\Etsy\EtsySyncEvent;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyInventoryService;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyListingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncEtsyListingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public int $listingId,
    ) {}

    public function handle(
        EtsyListingService $listingService,
        EtsyInventoryService $inventoryService,
        EtsySellableResolverInterface $sellableResolver,
        EtsyPriceCalculatorInterface $priceCalculator,
    ): void {
        $listing = EtsyListing::query()->with(['channelAccount', 'owner'])->findOrFail($this->listingId);
        $config = $listing->channelAccount->toConfig();
        $sellable = $sellableResolver->resolve($listing, $priceCalculator->calculate($listing, $config));

        $listingResult = $listingService->createOrUpdateListing($config, $sellable, $listing->etsy_listing_id);
        $remoteListingId = (string) data_get($listingResult, 'body.listing_id', data_get($listingResult, 'body.results.0.listing_id', ''));
        $inventoryResult = $remoteListingId !== ''
            ? $inventoryService->updateInventory($config, $remoteListingId, $sellable)
            : ['status' => 422, 'body' => [], 'payload' => $sellable->inventoryPayload];
        $imageResults = collect($sellable->imageUrls)
            ->values()
            ->map(fn (string $imageUrl, int $index): array => $remoteListingId !== ''
                ? $listingService->uploadImage($config, $remoteListingId, $imageUrl, $index + 1)
                : ['status' => 422, 'body' => [], 'payload' => ['image_url' => $imageUrl]])
            ->all();

        $listing->forceFill([
            'etsy_listing_id' => $remoteListingId !== '' ? $remoteListingId : $listing->etsy_listing_id,
            'status' => $listingResult['status'] < 300 ? 'listed' : 'failed',
            'sync_status' => $listingResult['status'] < 300 && $inventoryResult['status'] < 300 ? 'synced' : 'failed',
            'last_synced_at' => now(),
            'last_error' => $listingResult['status'] < 300 ? null : json_encode($listingResult['body']),
            'last_payload' => [
                'listing' => $listingResult['payload'],
                'inventory' => $inventoryResult['payload'],
                'images' => collect($imageResults)->pluck('payload')->all(),
            ],
            'last_remote_response' => [
                'listing' => $listingResult['body'],
                'inventory' => $inventoryResult['body'],
                'images' => collect($imageResults)->pluck('body')->all(),
            ],
        ])->save();

        EtsySyncEvent::query()->create([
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
