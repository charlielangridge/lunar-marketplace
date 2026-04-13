<?php

namespace Charlielangridge\LunarMarketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmazonNotificationCheckpoint extends Model
{
    protected $fillable = [
        'channel_account_id',
        'notification_type',
        'checkpoint',
        'meta',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }

    public function channelAccount(): BelongsTo
    {
        return $this->belongsTo(AmazonChannelAccount::class, 'channel_account_id');
    }
}
