<?php

namespace Charlielangridge\LunarMarketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmazonSyncEvent extends Model
{
    protected $fillable = [
        'channel_account_id',
        'listing_id',
        'event_type',
        'status',
        'idempotency_key',
        'request_payload',
        'response_payload',
        'error_message',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'request_payload' => 'array',
            'response_payload' => 'array',
            'processed_at' => 'datetime',
        ];
    }

    public function channelAccount(): BelongsTo
    {
        return $this->belongsTo(AmazonChannelAccount::class, 'channel_account_id');
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(AmazonListing::class, 'listing_id');
    }
}
