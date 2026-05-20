<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('portfolio_items', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');                  // translatable
            $table->json('description')->nullable(); // translatable
            $table->string('category')->index();
            $table->string('cover_image')->nullable();
            $table->json('images')->nullable();      // array of image paths
            $table->string('link')->nullable();
            $table->string('client_name')->nullable();
            $table->year('year')->nullable();
            $table->unsignedInteger('order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_items');
    }
};
