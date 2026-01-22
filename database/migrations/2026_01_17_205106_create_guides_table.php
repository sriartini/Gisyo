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
        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('specialization')->nullable(); // e.g., "Mountain Trekking", "Cultural Tours"
            $table->text('bio')->nullable();
            $table->string('photo')->nullable(); // Profile photo path
            $table->json('languages')->nullable(); // Array of languages spoken
            $table->integer('experience_years')->default(0);
            $table->decimal('rating', 3, 2)->default(0); // e.g., 4.85
            $table->string('status')->default('active'); // active, inactive
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guides');
    }
};
