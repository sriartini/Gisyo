<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('location');
            $table->string('type');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->string('duration');
            $table->integer('max_group_size');
            $table->string('status')->default('draft');
            $table->string('cover_image')->nullable();
            $table->json('facilities')->nullable(); // Stores valid JSON array of facility IDs
            $table->string('promotional_label')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};
