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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Destination name
            $table->string('tagline')->nullable(); // Short description
            $table->string('country'); // Country name
            $table->string('region')->nullable(); // City/region
            $table->text('description')->nullable(); // Full description (markdown)
            $table->decimal('price', 10, 2); // Price per person USD
            $table->integer('duration_days')->nullable(); // Trip duration
            $table->integer('max_group_size')->nullable(); // Max participants

            // Status relationship
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');

            $table->boolean('is_featured')->default(false); // Show on homepage
            $table->string('cover_image')->nullable(); // Main cover image path
            $table->json('gallery_images')->nullable(); // Array of image paths
            $table->json('itinerary')->nullable(); // Daily itinerary data
            $table->json('facilities')->nullable(); // Facility tags
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
