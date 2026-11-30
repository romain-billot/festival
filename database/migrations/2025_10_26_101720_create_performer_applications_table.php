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
        Schema::create('performer_applications', function (Blueprint $table) {
            $table->foreignId('application_id')->primary()->constrained()->onDelete('cascade');

            $table->longText('candidate_description');
            $table->integer('duration')->nullable();
            $table->boolean('flexible_duration')->default(false);
            $table->decimal('cost', 8, 2)->nullable();
            $table->longText('requirements')->nullable();

            $table->longText('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performer_applications');
    }
};
