<?php

use App\Modules\ApplicationManagement\Enums\ApplicationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('market_id')->constrained()->onDelete('cascade');
            $table->foreignId('exhibitor_id')->constrained()->onDelete('cascade');
            $table->enum('status', array_column(ApplicationStatus::cases(), 'value'))->default(ApplicationStatus::New->value);
            $table->enum('type', ['spot', 'workshop', 'performer']);
            $table->timestamp('seen_by_admin_at')->nullable();
            $table->timestamps();

            $table->index(['market_id', 'type']);
            $table->index(['type', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
