<?php

namespace Charlielangridge\LunarMarketplace\Jobs;

use Charlielangridge\LunarMarketplace\Contracts\AmazonOrderTransformerInterface;
use Charlielangridge\LunarMarketplace\Models\AmazonChannelAccount;
use Charlielangridge\LunarMarketplace\Models\AmazonExternalOrder;
use Charlielangridge\LunarMarketplace\Services\OrdersService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportAmazonOrdersJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public int $channelAccountId,
    ) {}

    public function handle(OrdersService $ordersService, AmazonOrderTransformerInterface $transformer): void
    {
        $account = AmazonChannelAccount::query()->findOrFail($this->channelAccountId);
        $payload = $ordersService->listOrders(
            $account->toConfig(),
            ['CreatedAfter' => now()->subDays(7)->toIso8601String()],
        );

        foreach (data_get($payload, 'payload.Orders', []) as $orderPayload) {
            $order = AmazonExternalOrder::query()->updateOrCreate(
                [
                    'channel_account_id' => $account->getKey(),
                    'amazon_order_id' => data_get($orderPayload, 'AmazonOrderId'),
                ],
                [
                    'purchase_date' => data_get($orderPayload, 'PurchaseDate'),
                    'status' => data_get($orderPayload, 'OrderStatus'),
                    'order_payload' => $orderPayload,
                    'imported_at' => now(),
                ],
            );

            $order->forceFill([
                'transformed_payload' => $transformer->transform($order, $orderPayload),
            ])->save();
        }
    }
}
