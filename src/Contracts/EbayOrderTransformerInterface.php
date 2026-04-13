<?php

namespace Charlielangridge\LunarMarketplace\Contracts;

interface EbayOrderTransformerInterface
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function transform(array $payload): array;
}
