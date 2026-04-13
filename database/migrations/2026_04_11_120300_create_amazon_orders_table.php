<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amazon_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_account_id')->constrained('amazon_channel_accounts')->cascadeOnDelete();
            $table->string('amazon_order_id')->index();
            $table->timestamp('purchase_date')->nullable();
            $table->string('status')->nullable();
            $table->json('order_payload')->nullable();
            $table->json('transformed_payload')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamp('imported_at')->nullable();
            $table->timestamp('shipment_confirmed_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();

            $table->unique(['channel_account_id', 'amazon_order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amazon_orders');
    }
};
