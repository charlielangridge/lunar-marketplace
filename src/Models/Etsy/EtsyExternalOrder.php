<?php

namespace Charlielangridge\LunarMarketplace\Models\Etsy;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EtsyExternalOrder extends Model
{
    protected $table = 'etsy_orders';

    protected $fillable = [
        'channel_account_id',
        'etsy_receipt_id',
        'order_payload',
        'transformed_payload',
        'status',
        'imported_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'order_payload' => 'array',
            'transformed_payload' => 'array',
            'imported_at' => 'datetime',
        ];
    }

    public function channelAccount(): BelongsTo
    {
        return $this->belongsTo(EtsyChannelAccount::class, 'channel_account_id');
    }
}
