<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

use Charlielangridge\LunarMarketplace\Models\Etsy\EtsyExternalOrder;

interface EtsyOrderTransformerInterface
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function transform(EtsyExternalOrder $order, array $payload): array;
}
