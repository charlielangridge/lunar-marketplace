<?php

namespace Charlielangridge\LunarMarketplace\Jobs;

use Charlielangridge\LunarMarketplace\Models\AmazonExternalOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AcknowledgeAmazonOrderJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public int $orderId,
    ) {}

    public function handle(): void
    {
        $order = AmazonExternalOrder::query()->findOrFail($this->orderId);
        $order->forceFill([
            'acknowledged_at' => now(),
            'status' => 'acknowledged',
        ])->save();
    }
}
