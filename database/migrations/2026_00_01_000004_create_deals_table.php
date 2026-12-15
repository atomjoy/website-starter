<?php

use App\Enums\DealStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->nullable()->unique()->constrained('leads')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('backup_user_id')->nullable()->constrained('users')->nullOnDelete();

            // Podstawowe informacje o transakcji
            $table->string('title'); // Np. "Jan Kowalski Firma XYZ"
            $table->string('status')->default(DealStatus::PROPOSAL_PREPARATION->value);
            $table->text('note')->nullable();
            $table->unsignedInteger('probability')->default(10);

            // Finanse
            $table->decimal('estimated_value', 12, 2)->nullable();
            $table->decimal('actual_value', 12, 2)->nullable();

            // Analityka zamknięcia transakcji
            $table->timestamp('closed_at')->nullable();
            $table->string('lost_reason')->nullable();

            // Default
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
