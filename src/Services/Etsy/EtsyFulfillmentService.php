<?php

namespace Charlielangridge\LunarMarketplace\Services\Etsy;

use Charlielangridge\LunarMarketplace\Data\EtsyChannelConfig;

class EtsyFulfillmentService
{
    public function __construct(
        private readonly EtsyClient $client,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function createReceiptShipment(EtsyChannelConfig $config, string $receiptId, array $payload): array
    {
        $response = $this->client->request(
            $config,
            'POST',
            '/v3/application/shops/'.$config->shopId.'/receipts/'.$receiptId.'/tracking',
            $payload,
        );

        return [
            'status' => $response->status(),
            'body' => $response->json(),
            'payload' => $payload,
        ];
    }
}
