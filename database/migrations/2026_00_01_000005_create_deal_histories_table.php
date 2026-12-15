<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deal_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deal_id')->constrained('deals')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // Kto dokonał tej zmiany

            // Typ akcji, np. 'status_change', 'owner_change', 'status_change'
            $table->string('type')->default('status_change');

            // Logowanie zmian statusu
            $table->string('old_status')->nullable();
            $table->string('new_status')->nullable();

            // Wymagana notatka
            $table->text('note')->nullable();
            $table->decimal('estimated_value', 12, 2)->nullable()->default(0);
            $table->decimal('actual_value', 12, 2)->nullable()->default(0);

            // Stan kryteriów w momencie
            $table->unsignedTinyInteger('qualification_level')->nullable()->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deal_histories');
    }
};
