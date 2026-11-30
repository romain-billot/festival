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
        Schema::create('exhibitors', function (Blueprint $table) {
            $table->id();
            $table->string('firstname')->nullable();
            $table->string('lastname')->nullable();
            $table->string('pronoun')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->unique();
            $table->foreignId('address_id')->nullable();
            $table->string('company')->nullable();
            $table->string('social_media')->nullable();
            $table->text('description')->nullable();
            $table->text('other_category')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('data_retention_consent')->default(false);
            $table->string('locale')->nullable()->default('fr');
            $table->timestamps();

            // Index
            $table->index(['firstname', 'lastname']);
            $table->index('email');
            $table->index('company');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exhibitors');
    }
};
