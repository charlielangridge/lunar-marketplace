<?php

namespace Charlielangridge\LunarMarketplace\Models;

use Charlielangridge\LunarMarketplace\Data\AmazonChannelConfig;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AmazonChannelAccount extends Model
{
    protected $fillable = [
        'name',
        'marketplace_code',
        'marketplace_id',
        'region',
        'base_url',
        'seller_id',
        'refresh_token',
        'lwa_client_id',
        'lwa_client_secret',
        'aws_access_key_id',
        'aws_secret_access_key',
        'aws_session_token',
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
        return $this->hasMany(AmazonListing::class, 'channel_account_id');
    }

    public function toConfig(): AmazonChannelConfig
    {
        return new AmazonChannelConfig(
            accountName: $this->name,
            marketplaceCode: $this->marketplace_code,
            marketplaceId: $this->marketplace_id,
            region: $this->region,
            baseUrl: $this->base_url,
            sellerId: $this->seller_id,
            refreshToken: $this->refresh_token,
            lwaClientId: $this->lwa_client_id,
            lwaClientSecret: $this->lwa_client_secret,
            awsAccessKeyId: $this->aws_access_key_id,
            awsSecretAccessKey: $this->aws_secret_access_key,
            awsSessionToken: $this->aws_session_token,
            currency: $this->currency,
            feeConfiguration: $this->fee_configuration ?? [],
        );
    }
}
