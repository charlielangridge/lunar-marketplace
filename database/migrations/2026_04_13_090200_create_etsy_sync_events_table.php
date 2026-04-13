<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etsy_sync_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_account_id')->constrained('etsy_channel_accounts')->cascadeOnDelete();
            $table->foreignId('listing_id')->nullable()->constrained('etsy_listings')->nullOnDelete();
            $table->string('event_type');
            $table->string('status');
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etsy_sync_events');
    }
};
