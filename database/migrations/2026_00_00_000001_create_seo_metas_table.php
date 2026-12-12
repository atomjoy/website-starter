<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seos', function (Blueprint $table) {
            $table->id();
            $table->string('url')->unique();
            $table->string('title', 70)->nullable();
            $table->string('description', 160)->nullable();
            $table->string('keywords')->nullable();
            $table->string('robots', 100)->default('index, follow');
            $table->string('canonical')->nullable();

            // Open Graph (Social Media)
            $table->string('og_title', 95)->nullable();
            $table->string('og_description', 200)->nullable();
            $table->string('og_image')->nullable();

            // Dane strukturalne JSON
            $table->json('schema')->nullable();
            $table->json('breadcrumbs')->nullable();
            $table->json('alternates')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seos');
    }
};
