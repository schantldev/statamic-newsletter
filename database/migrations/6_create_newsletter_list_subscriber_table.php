<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('newsletter_list_subscriber', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('newsletter_list_id');
            $table->unsignedBigInteger('subscriber_id');

            $table->foreign('newsletter_list_id')->references('id')->on('newsletter_lists')->cascadeOnDelete();
            $table->foreign('subscriber_id')->references('id')->on('subscribers')->cascadeOnDelete();
            $table->unique(['newsletter_list_id', 'subscriber_id'], 'newsletter_list_subscriber_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('newsletter_list_subscriber');
    }
};
