<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amazon_notification_checkpoints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('channel_account_id')->constrained('amazon_channel_accounts')->cascadeOnDelete();
            $table->string('notification_type');
            $table->string('checkpoint')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['channel_account_id', 'notification_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amazon_notification_checkpoints');
    }
};
