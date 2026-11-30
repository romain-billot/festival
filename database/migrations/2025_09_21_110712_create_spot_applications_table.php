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
        Schema::create('spot_applications', function (Blueprint $table) {
            $table->foreignId('application_id')->primary()->constrained()->onDelete('cascade');
            $table->foreignId('spot_id')->constrained();

            // Données candidat
            $table->boolean('spot_sharing')->default(false);
            $table->string('information_sharing')->nullable();
            $table->boolean('need_larger_space')->default(false);
            $table->longText('need_larger_space_details')->nullable();
            $table->longText('location_preference')->nullable();
            $table->longText('requirements')->nullable();

            // Données organisateur (remplies après approbation)
            $table->string('stand_id')->nullable();
            $table->longText('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spot_applications');
    }
};
