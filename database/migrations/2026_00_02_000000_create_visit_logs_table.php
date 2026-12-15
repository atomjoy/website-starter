<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45);
            $table->string('country_code', 3)->default('XX');
            $table->string('city')->nullable();
            $table->string('url_path');
            $table->string('user_agent', 255)->nullable();
            $table->string('session_hash', 64); // Służy do zliczania "unikalnych" użytkowników
            $table->timestamp('created_at')->useCurrent();
            // Dodaje pole na domenę źródłową z indeksem dla szybkich grupowań
            $table->string('referrer_host', 100)->default('Bezpośrednie');
            $table->index('referrer_host');
            // Dodaje pole na identyfikator z ciasteczka (UUID) z indeksem
            $table->uuid('visitor_uid')->nullable();
            $table->index('visitor_uid');
            // Browser, os
            $table->string('os_name', 30)->default('Nieznany');
            $table->string('browser_name', 30)->default('Nieznana');
            $table->index('os_name');
            $table->index('browser_name');
            // Ids
            $table->boolean('is_brand_new_user')->default(false)->index();
            $table->boolean('is_new_session')->default(false)->index();
            // Indeksy dla bardzo szybkiego generowania wykresów w panelu
            $table->index(['created_at', 'session_hash']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visit_logs');
    }
};
