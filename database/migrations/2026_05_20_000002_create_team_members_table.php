<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('name');           // translatable
            $table->json('role');           // translatable
            $table->json('bio')->nullable(); // translatable
            $table->string('photo')->nullable();
            $table->json('social_links')->nullable(); // {linkedin, x, instagram, behance, dribbble, email}
            $table->unsignedInteger('order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
