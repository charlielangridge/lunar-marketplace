<?php

namespace Charlielangridge\LunarMarketplace\Jobs;

use Charlielangridge\LunarMarketplace\Models\AmazonListing;
use Charlielangridge\LunarMarketplace\Services\ListingsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SyncAmazonInventoryJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public int $listingId,
    ) {}

    public function handle(ListingsService $listingsService): void
    {
        $listing = AmazonListing::query()->with('channelAccount')->findOrFail($this->listingId);
        if (! $listing->sync_inventory) {
            return;
        }

        $listingsService->patchListing(
            $listing->channelAccount->toConfig(),
            $listing->seller_sku,
            [[
                'op' => 'replace',
                'path' => '/attributes/fulfillment_availability',
                'value' => [[
                    'fulfillment_channel_code' => 'DEFAULT',
                    'quantity' => data_get($listing->owner, 'stock', 0),
                ]],
            ]],
        );

        $listing->forceFill([
            'sync_status' => 'inventory_synced',
            'last_synced_at' => now(),
        ])->save();
    }
}
