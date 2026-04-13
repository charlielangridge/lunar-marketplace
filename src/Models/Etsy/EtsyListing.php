<?php

namespace Charlielangridge\LunarMarketplace\Models\Etsy;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class EtsyListing extends Model
{
    protected $fillable = [
        'channel_account_id',
        'owner_type',
        'owner_id',
        'sku',
        'etsy_listing_id',
        'marketplace_code',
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
        return $this->belongsTo(EtsyChannelAccount::class, 'channel_account_id');
    }

    public function owner(): MorphTo
    {
        return $this->morphTo();
    }

    public function syncEvents(): HasMany
    {
        return $this->hasMany(EtsySyncEvent::class, 'listing_id');
    }
}
