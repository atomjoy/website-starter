<?php

use App\Enums\LeadStatus;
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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('backup_user_id')->nullable()->constrained('users')->nullOnDelete();

            // Form
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone')->nullable();
            $table->string('company')->nullable();
            $table->text('message')->nullable();
            $table->text('note')->nullable();

            // Optional
            $table->decimal('cost', 12, 2)->nullable()->default(0);
            $table->string('status')->nullable()->default(LeadStatus::PENDING->value); // np. pending, contacted, qualified, lost

            // Utm
            $table->string('utm_source')->nullable()->default('website'); // np. facebook, google, polecenie
            $table->string('utm_campaign')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_term')->nullable();
            $table->string('utm_content')->nullable();
            $table->string('utm_id')->nullable();
            $table->string('utm_source_platform')->nullable();
            $table->string('adsid')->nullable();

            // Configurator
            $table->json('meta_data')->nullable();
            $table->string('browser')->nullable();
            $table->string('ip')->nullable();
            $table->text('url')->nullable();

            // Flagi oznaczające spełnienie kryteriów kwalifikacyjnych (np. BANT Od 0 do 4)
            $table->unsignedTinyInteger('qualification_level')->default(0);
            $table->boolean('has_budget')->default(false);                 // B - Budget
            $table->boolean('has_authority')->default(false);              // A - Authority
            $table->boolean('has_defined_need')->default(false);           // N - Need
            $table->boolean('has_timeline')->default(false);               // T - Timeline
            $table->unsignedInteger('score')->default(0); // Wartośc według sprzedawcy 1-5

            // Notatki
            $table->text('note_has_budget')->nullable();
            $table->text('note_has_authority')->nullable();
            $table->text('note_has_defined_need')->nullable();
            $table->text('note_has_timeline')->nullable();

            // Timestampy analityczne:
            $table->timestamp('contacted_at')->nullable(); // Kiedy handlowiec podjął pierwszą akcję
            $table->timestamp('qualified_at')->nullable(); // Kiedy lead stał się oficjalną szansą sprzedaży
            $table->timestamp('delayed_at')->nullable();   // Kiedy temat został zamrożony na przyszłość
            $table->timestamp('lost_at')->nullable();      // Kiedy klient zrezygnował

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
