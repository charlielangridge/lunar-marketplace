<?php

namespace Charlielangridge\LunarMarketplace\Models;

use Charlielangridge\LunarMarketplace\Enums\AmazonCustomizationMode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class AmazonListing extends Model
{
    protected $fillable = [
        'channel_account_id',
        'owner_type',
        'owner_id',
        'seller_sku',
        'asin',
        'external_listing_id',
        'product_type',
        'marketplace_code',
        'customization_mode',
        'status',
        'sync_status',
        'last_synced_at',
        'last_error',
        'last_payload',
        'last_remote_response',
        'sync_price',
        'sync_inventory',
    ];

    protected function casts(): array
    {
        return [
            'customization_mode' => AmazonCustomizationMode::class,
            'last_synced_at' => 'datetime',
            'last_payload' => 'array',
            'last_remote_response' => 'array',
            'sync_price' => 'bool',
            'sync_inventory' => 'bool',
        ];
    }

    public function channelAccount(): BelongsTo
    {
        return $this->belongsTo(AmazonChannelAccount::class, 'channel_account_id');
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    public function syncEvents(): HasMany
    {
        return $this->hasMany(AmazonSyncEvent::class, 'listing_id');
    }
}
