<?php

namespace Charlielangridge\LunarMarketplace\Models\Ebay;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class EbayListing extends Model
{
    protected $fillable = [
        'channel_account_id',
        'owner_type',
        'owner_id',
        'sku',
        'offer_id',
        'listing_id',
        'marketplace_code',
        'format',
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
            'last_synced_at' => 'datetime',
            'last_payload' => 'array',
            'last_remote_response' => 'array',
            'sync_price' => 'bool',
            'sync_inventory' => 'bool',
        ];
    }

    public function channelAccount(): BelongsTo
    {
        return $this->belongsTo(EbayChannelAccount::class, 'channel_account_id');
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    public function syncEvents(): HasMany
    {
        return $this->hasMany(EbaySyncEvent::class, 'listing_id');
    }
}
