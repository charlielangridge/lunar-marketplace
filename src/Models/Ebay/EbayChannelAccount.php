<?php

namespace Charlielangridge\LunarMarketplace\Models\Ebay;

use Charlielangridge\LunarMarketplace\Data\EbayChannelConfig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EbayChannelAccount extends Model
{
    protected $fillable = [
        'name',
        'marketplace_code',
        'marketplace_id',
        'base_url',
        'client_id',
        'client_secret',
        'refresh_token',
        'merchant_location_key',
        'currency',
        'fee_configuration',
        'sync_configuration',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'fee_configuration' => 'array',
            'sync_configuration' => 'array',
            'active' => 'bool',
        ];
    }

    public function listings(): HasMany
    {
        return $this->hasMany(EbayListing::class, 'channel_account_id');
    }

    public function toConfig(): EbayChannelConfig
    {
        return new EbayChannelConfig(
            accountName: $this->name,
            marketplaceCode: $this->marketplace_code,
            marketplaceId: $this->marketplace_id,
            baseUrl: $this->base_url,
            clientId: $this->client_id,
            clientSecret: $this->client_secret,
            refreshToken: $this->refresh_token,
            merchantLocationKey: $this->merchant_location_key,
            currency: $this->currency,
            feeConfiguration: $this->fee_configuration ?? [],
        );
    }
}
