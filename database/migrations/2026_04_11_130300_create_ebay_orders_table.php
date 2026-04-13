<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebay_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_account_id')->constrained('ebay_channel_accounts')->cascadeOnDelete();
            $table->string('ebay_order_id')->index();
            $table->json('order_payload')->nullable();
            $table->json('transformed_payload')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('imported_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->unique(['channel_account_id', 'ebay_order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebay_orders');
    }
};
