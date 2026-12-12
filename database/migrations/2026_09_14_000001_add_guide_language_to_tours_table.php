<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Guide language was previously not modelled at all, which is why the site
 * could advertise "100% Deutschsprachig" across every tour — including shared
 * departures that are guided in English. Storing it per tour makes the claim
 * checkable, and lets each tour page state the truth for that specific tour.
 *
 * `tour_type` is added at the same time because the shared/private distinction
 * is what usually determines the guide language, and visitors need to see both
 * to understand the price.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            // 'de' = German-guided, 'en' = English-guided,
            // 'de_en' = German or English on request, null = not yet confirmed.
            $table->string('guide_language', 10)->nullable()->after('max_pax');
            // 'private' | 'shared' | null (not yet confirmed)
            $table->string('tour_type', 20)->nullable()->after('guide_language');
        });
    }

    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $table->dropColumn(['guide_language', 'tour_type']);
        });
    }
};
