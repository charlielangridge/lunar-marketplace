<?php

namespace Charlielangridge\LunarMarketplace\Jobs\Etsy;

use Charlielangridge\LunarMarketplace\Contracts\EtsyOrderTransformerInterface;
use Charlielangridge\LunarMarketplace\Models\Etsy\EtsyChannelAccount;
use Charlielangridge\LunarMarketplace\Models\Etsy\EtsyExternalOrder;
use Charlielangridge\LunarMarketplace\Services\Etsy\EtsyOrderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ImportEtsyOrdersJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        public int $channelAccountId,
    ) {}

    public function handle(EtsyOrderService $orderService, EtsyOrderTransformerInterface $transformer): void
    {
        $account = EtsyChannelAccount::query()->findOrFail($this->channelAccountId);
        $payload = $orderService->listReceipts($account->toConfig());

        foreach (data_get($payload, 'results', []) as $orderPayload) {
            $order = EtsyExternalOrder::query()->updateOrCreate(
                [
                    'channel_account_id' => $account->getKey(),
                    'etsy_receipt_id' => (string) data_get($orderPayload, 'receipt_id'),
                ],
                [
                    'status' => (string) data_get($orderPayload, 'status'),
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
