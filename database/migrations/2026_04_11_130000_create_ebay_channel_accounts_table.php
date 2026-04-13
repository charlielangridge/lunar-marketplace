<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ebay_channel_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('marketplace_code')->index();
            $table->string('marketplace_id');
            $table->string('base_url');
            $table->string('client_id');
            $table->text('client_secret');
            $table->text('refresh_token');
            $table->string('merchant_location_key');
            $table->string('currency', 3)->default('GBP');
            $table->json('fee_configuration')->nullable();
            $table->json('sync_configuration')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ebay_channel_accounts');
    }
};
