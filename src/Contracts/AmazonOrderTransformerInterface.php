<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

use Charlielangridge\LunarMarketplace\Models\AmazonExternalOrder;

interface AmazonOrderTransformerInterface
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function transform(AmazonExternalOrder $order, array $payload): array;
}
