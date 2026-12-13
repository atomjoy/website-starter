<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lead_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Kto dokonał tej zmiany

            // Typ akcji, np. 'status_change', 'owner_change', 'status_change'
            $table->string('type')->default('status_change');

            // Logowanie zmian statusu
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();

            // Wymagana notatka
            $table->text('note')->nullable();

            // Stan kryteriów w momencie
            $table->unsignedTinyInteger('qualification_level')->nullable()->default(0);
            $table->boolean('has_budget')->default(false);
            $table->boolean('has_authority')->default(false);
            $table->boolean('has_defined_need')->default(false);
            $table->boolean('has_timeline')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lead_histories');
    }
};
