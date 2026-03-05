<?php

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
        // Remove JSON columns from packages
        Schema::table('packages', function (Blueprint $table) {
            $table->dropColumn(['itinerary', 'whats_included', 'whats_excluded']);
        });

        // Create Itineraries Table
        Schema::create('package_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->integer('day');
            $table->string('time')->nullable();
            $table->string('activity');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Create Inclusions Table
        Schema::create('package_inclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->string('content');
            $table->timestamps();
        });

        // Create Galleries Table
        Schema::create('package_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->string('image');
            $table->string('title')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_galleries');
        Schema::dropIfExists('package_inclusions');
        Schema::dropIfExists('package_itineraries');

        Schema::table('packages', function (Blueprint $table) {
            $table->json('itinerary')->nullable()->after('description');
            $table->json('whats_included')->nullable()->after('itinerary');
            $table->json('whats_excluded')->nullable()->after('whats_included');
        });
    }
};
