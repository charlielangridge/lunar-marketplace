<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('amazon_channel_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('marketplace_code')->index();
            $table->string('marketplace_id');
            $table->string('region');
            $table->string('base_url');
            $table->string('seller_id');
            $table->text('refresh_token');
            $table->string('lwa_client_id');
            $table->text('lwa_client_secret');
            $table->string('aws_access_key_id');
            $table->text('aws_secret_access_key');
            $table->text('aws_session_token')->nullable();
            $table->string('currency', 3)->default('GBP');
            $table->json('fee_configuration')->nullable();
            $table->json('sync_configuration')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('amazon_channel_accounts');
    }
};
