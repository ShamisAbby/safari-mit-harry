<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * External (business-level) reviews  e.g. copied over from the Google
     * Business Profile or TripAdvisor.
     *
     * Deliberately a separate table from `reviews`: those belong to a specific
     * tour, require an email, and recalculate that tour's star rating on save.
     * External reviews are about the business as a whole, have no email, and
     * must not distort per-tour ratings.
     */
    public function up(): void
    {
        Schema::create('google_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('source')->default('google');   // google | tripadvisor
            $table->string('author_name');
            $table->string('author_country')->nullable();
            $table->string('author_photo')->nullable();    // optional avatar URL/path
            $table->unsignedTinyInteger('rating');         // 1–5
            $table->text('content');
            $table->date('review_date')->nullable();
            $table->string('review_url')->nullable();      // link back to the original
            $table->boolean('is_visible')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('google_reviews');
    }
};
