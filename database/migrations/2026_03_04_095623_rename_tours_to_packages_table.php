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
        Schema::rename('tours', 'packages');

        Schema::table('packages', function (Blueprint $table) {
            $table->foreignId('destination_id')->nullable()->after('id')->constrained()->onDelete('set null');
            $table->json('itinerary')->nullable()->after('description');
            $table->json('whats_included')->nullable()->after('itinerary');
            $table->json('whats_excluded')->nullable()->after('whats_included');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('packages', function (Blueprint $table) {
            $table->dropForeign(['destination_id']);
            $table->dropColumn(['destination_id', 'itinerary', 'whats_included', 'whats_excluded']);
        });

        Schema::rename('packages', 'tours');
    }
};
