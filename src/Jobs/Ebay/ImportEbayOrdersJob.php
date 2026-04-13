<?php

namespace Charlielangridge\LunarMarketplace\Jobs\Ebay;

use Charlielangridge\LunarMarketplace\Contracts\EbayOrderTransformerInterface;
use Charlielangridge\LunarMarketplace\Models\Ebay\EbayChannelAccount;
use Charlielangridge\LunarMarketplace\Models\Ebay\EbayExternalOrder;
use Charlielangridge\LunarMarketplace\Services\Ebay\EbayOrderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportEbayOrdersJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public int $channelAccountId,
    ) {}

    public function handle(EbayOrderService $orderService, EbayOrderTransformerInterface $transformer): void
    {
        $account = EbayChannelAccount::query()->findOrFail($this->channelAccountId);
        $payload = $orderService->listOrders($account->toConfig());

        foreach (data_get($payload, 'orders', []) as $orderPayload) {
            $order = EbayExternalOrder::query()->updateOrCreate(
                [
                    'channel_account_id' => $account->getKey(),
                    'ebay_order_id' => data_get($orderPayload, 'orderId'),
                ],
                [
                    'status' => data_get($orderPayload, 'orderFulfillmentStatus'),
                    'order_payload' => $orderPayload,
                    'imported_at' => now(),
                ],
            );

            $order->forceFill([
                'transformed_payload' => $transformer->transform($orderPayload),
            ])->save();
        }
    }
}
