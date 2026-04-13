<?php

namespace Charlielangridge\LunarMarketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmazonExternalOrder extends Model
{
    protected $table = 'amazon_orders';

    protected $fillable = [
        'channel_account_id',
        'amazon_order_id',
        'purchase_date',
        'status',
        'order_payload',
        'transformed_payload',
        'acknowledged_at',
        'imported_at',
        'shipment_confirmed_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'datetime',
            'order_payload' => 'array',
            'transformed_payload' => 'array',
            'acknowledged_at' => 'datetime',
            'imported_at' => 'datetime',
            'shipment_confirmed_at' => 'datetime',
        ];
    }

    public function channelAccount(): BelongsTo
    {
        return $this->belongsTo(AmazonChannelAccount::class, 'channel_account_id');
    }
}
