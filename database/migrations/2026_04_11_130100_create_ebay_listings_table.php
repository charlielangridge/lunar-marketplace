<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebay_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_account_id')->constrained('ebay_channel_accounts')->cascadeOnDelete();
            $table->morphs('owner');
            $table->string('sku')->index();
            $table->string('offer_id')->nullable()->index();
            $table->string('listing_id')->nullable()->index();
            $table->string('marketplace_code')->index();
            $table->string('format')->default('FIXED_PRICE');
            $table->string('status')->default('draft');
            $table->string('sync_status')->default('pending');
            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_error')->nullable();
            $table->json('last_payload')->nullable();
            $table->json('last_remote_response')->nullable();
            $table->boolean('sync_price')->default(true);
            $table->boolean('sync_inventory')->default(true);
            $table->timestamps();

            $table->unique(['channel_account_id', 'sku']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebay_listings');
    }
};
