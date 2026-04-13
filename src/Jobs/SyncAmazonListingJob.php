<?php

namespace Charlielangridge\LunarMarketplace\Jobs;

use Charlielangridge\LunarMarketplace\Contracts\AmazonPriceCalculatorInterface;
use Charlielangridge\LunarMarketplace\Contracts\AmazonSellableResolverInterface;
use Charlielangridge\LunarMarketplace\Models\AmazonListing;
use Charlielangridge\LunarMarketplace\Models\AmazonSyncEvent;
use Charlielangridge\LunarMarketplace\Services\ListingsService;
use Charlielangridge\LunarMarketplace\Support\IdempotencyKeyFactory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncAmazonListingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(
        public int $listingId,
    ) {}

    public function handle(
        ListingsService $listingsService,
        AmazonSellableResolverInterface $sellableResolver,
        AmazonPriceCalculatorInterface $priceCalculator,
        IdempotencyKeyFactory $idempotencyKeyFactory,
    ): void {
        $listing = AmazonListing::query()->with(['channelAccount', 'owner'])->findOrFail($this->listingId);
        $channel = $listing->channelAccount;
        $config = $channel->toConfig();

        $sellable = $sellableResolver->resolve($listing);
        $priceBreakdown = $priceCalculator->calculate($listing, $config);
        $result = $listingsService->putListing($config, $sellable, $priceBreakdown);

        $listing->forceFill([
            'status' => $result['status'] < 300 ? 'listed' : 'failed',
            'sync_status' => $result['status'] < 300 ? 'synced' : 'failed',
            'last_synced_at' => now(),
            'last_error' => $result['status'] < 300 ? null : json_encode($result['body']),
            'last_payload' => $result['payload'],
            'last_remote_response' => $result['body'],
        ])->save();

        AmazonSyncEvent::query()->create([
            'channel_account_id' => $channel->getKey(),
            'listing_id' => $listing->getKey(),
            'event_type' => 'listing_sync',
            'status' => $listing->sync_status,
            'idempotency_key' => $idempotencyKeyFactory->make($listing, 'listing_sync'),
            'request_payload' => $result['payload'],
            'response_payload' => $result['body'],
            'error_message' => $listing->last_error,
            'processed_at' => now(),
        ]);
    }
}
