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
        Schema::create('workshop_applications', function (Blueprint $table) {
            $table->foreignId('application_id')->primary()->constrained()->onDelete('cascade');

            // Données candidat
            $table->longText('candidate_description');
            $table->integer('duration'); // en minutes (30, 45, 60, 90)
            $table->boolean('flexible_duration')->default(false);
            $table->integer('max_capacity')->nullable();
            $table->decimal('cost', 8, 2)->nullable();
            $table->decimal('participant_cost', 8, 2)->nullable();
            $table->longText('requirements')->nullable();

            // Données organisateur (remplies après approbation)
            $table->enum('payment_type', ['free', 'organiser_pays', 'participant_pays'])->nullable();
            $table->decimal('animator_fee', 8, 2)->nullable();
            $table->decimal('participant_price', 8, 2)->nullable();
            $table->longText('notes')->nullable();

            $table->timestamps();

            $table->index('payment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workshop_applications');
    }
};
