<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug', 255)->unique();
            $table->string('description')->nullable();
            $table->string('link_name')->nullable();
            $table->longText('content')->nullable();
            $table->boolean('show_menu')->nullable()->default(1);
            $table->boolean('show_footer')->nullable()->default(1);
            $table->boolean('show_form')->nullable()->default(0);
            // Show link in menu
            $table->boolean('header')->nullable()->default(0);
            $table->boolean('footer')->nullable()->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
