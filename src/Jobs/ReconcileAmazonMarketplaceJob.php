<?php

namespace Charlielangridge\LunarMarketplace\Jobs;

use Charlielangridge\LunarMarketplace\Models\AmazonChannelAccount;
use Charlielangridge\LunarMarketplace\Models\AmazonListing;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ReconcileAmazonMarketplaceJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public int $channelAccountId,
    ) {}

    public function handle(): void
    {
        $account = AmazonChannelAccount::query()->findOrFail($this->channelAccountId);

        AmazonListing::query()
            ->where('channel_account_id', $account->getKey())
            ->where(fn ($query) => $query
                ->whereNull('last_synced_at')
                ->orWhere('last_synced_at', '<', now()->subHours(12)))
            ->each(fn (AmazonListing $listing) => SyncAmazonListingJob::dispatch($listing->getKey()));
    }
}
