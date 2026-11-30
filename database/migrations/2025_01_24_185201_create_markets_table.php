<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('markets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('image')->nullable();
            $table->longText('description')->nullable();
            $table->longText('description_en')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->foreignId('market_category_id')->nullable();
            $table->dateTime('registration_deadline')->nullable();
            $table->dateTime('confirmation_deadline')->nullable();
            $table->foreignId('location_id')->nullable();
            $table->decimal('location_price', 8, 2)->nullable();
            $table->longText('spots_information')->nullable();
            $table->longText('spots_information_en')->nullable();
            $table->longText('workshops_information')->nullable();
            $table->longText('workshops_information_en')->nullable();
            $table->longText('performers_information')->nullable();
            $table->longText('performers_information_en')->nullable();
            $table->longText('notes')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('markets');
    }
};
