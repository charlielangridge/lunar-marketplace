<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('etsy_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_account_id')->constrained('etsy_channel_accounts')->cascadeOnDelete();
            $table->string('etsy_receipt_id')->index();
            $table->json('order_payload')->nullable();
            $table->json('transformed_payload')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('imported_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->unique(['channel_account_id', 'etsy_receipt_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('etsy_orders');
    }
};
