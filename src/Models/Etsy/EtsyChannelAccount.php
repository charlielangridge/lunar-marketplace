<?php

namespace Charlielangridge\LunarMarketplace\Models\Etsy;

use Charlielangridge\LunarMarketplace\Data\EtsyChannelConfig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EtsyChannelAccount extends Model
{
    protected $fillable = [
        'name',
        'marketplace_code',
        'base_url',
        'shop_id',
        'client_id',
        'client_secret',
        'refresh_token',
        'api_key',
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
        return $this->hasMany(EtsyListing::class, 'channel_account_id');
    }

    public function toConfig(): EtsyChannelConfig
    {
        return new EtsyChannelConfig(
            accountName: $this->name,
            marketplaceCode: $this->marketplace_code,
            baseUrl: $this->base_url,
            shopId: $this->shop_id,
            clientId: $this->client_id,
            clientSecret: $this->client_secret,
            refreshToken: $this->refresh_token,
            apiKey: $this->api_key,
            currency: $this->currency,
            feeConfiguration: $this->fee_configuration ?? [],
        );
    }
}
