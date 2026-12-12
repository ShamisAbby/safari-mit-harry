<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable();
            $table->string('avatar')->nullable();
            $table->boolean('is_active')->default(true);
        });

        // Tour Categories
        Schema::create('tour_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_de');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->string('type')->default('safari'); // safari, zanzibar
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Tours
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('tour_categories')->onDelete('cascade');
            $table->string('title');
            $table->string('title_de');
            $table->string('slug')->unique();
            $table->text('overview')->nullable();
            $table->text('overview_de')->nullable();
            $table->string('duration');
            $table->string('duration_de')->nullable();
            $table->string('location');
            $table->string('location_de')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('video_url')->nullable();
            $table->integer('min_pax')->default(1);
            $table->integer('max_pax')->default(20);
            $table->decimal('adult_price', 10, 2)->default(0);
            $table->decimal('child_price', 10, 2)->default(0);
            $table->string('currency')->default('USD');
            $table->text('highlights')->nullable();
            $table->text('tour_map_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('review_count')->default(0);
            $table->integer('booking_count')->default(0);
            // SEO
            $table->string('seo_title')->nullable();
            $table->string('seo_title_de')->nullable();
            $table->text('seo_description')->nullable();
            $table->text('seo_description_de')->nullable();
            $table->string('seo_keywords')->nullable();
            $table->timestamps();
        });

        // Tour Gallery
        Schema::create('tour_galleries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->string('image');
            $table->string('caption')->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Tour Inclusions
        Schema::create('tour_inclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->string('item');
            $table->string('item_de');
            $table->timestamps();
        });

        // Tour Exclusions
        Schema::create('tour_exclusions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->string('item');
            $table->string('item_de');
            $table->timestamps();
        });

        // Tour Itinerary
        Schema::create('tour_itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->integer('day_number');
            $table->string('title');
            $table->string('title_de');
            $table->text('description');
            $table->text('description_de');
            $table->string('meals')->nullable();
            $table->string('accommodation')->nullable();
            $table->timestamps();
        });

        // Tour FAQs
        Schema::create('tour_faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->string('question');
            $table->string('question_de');
            $table->text('answer');
            $table->text('answer_de');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // Tour Accommodations
        Schema::create('tour_accommodations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('image')->nullable();
            $table->integer('min_pax')->default(1);
            $table->integer('max_pax')->default(20);
            $table->decimal('price_per_person', 10, 2)->default(0);
            $table->string('room_type')->nullable();
            $table->text('description')->nullable();
            $table->text('description_de')->nullable();
            $table->string('category')->default('standard'); // standard, deluxe, luxury
            $table->timestamps();
        });

        // Bookings
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_ref')->unique();
            $table->foreignId('tour_id')->constrained()->onDelete('restrict');
            $table->foreignId('accommodation_id')->nullable()->constrained('tour_accommodations')->onDelete('set null');
            // Customer Info
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone');
            $table->string('nationality')->nullable();
            $table->string('passport_number')->nullable();
            // Booking Details
            $table->date('travel_date');
            $table->integer('adults')->default(1);
            $table->integer('children')->default(0);
            $table->string('special_requests')->nullable();
            // Pricing
            $table->decimal('adult_price', 10, 2);
            $table->decimal('child_price', 10, 2)->default(0);
            $table->decimal('accommodation_price', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->string('currency')->default('USD');
            // Status
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])->default('pending');
            $table->enum('payment_status', ['unpaid', 'partial', 'paid', 'refunded'])->default('unpaid');
            $table->string('payment_method')->nullable();
            $table->string('payment_transaction_id')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        // Reviews
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->string('reviewer_name');
            $table->string('reviewer_email');
            $table->string('reviewer_country')->nullable();
            $table->string('reviewer_image')->nullable();
            $table->integer('rating'); // 1-5
            $table->string('title')->nullable();
            $table->text('content');
            $table->date('travel_date')->nullable();
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        // Site Settings
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->timestamps();
        });

        // Newsletter Subscribers
        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('name')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();
        });

        // Contact Messages
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->text('admin_reply')->nullable();
            $table->timestamps();
        });

        // Media Library
        Schema::create('media_files', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('original_name');
            $table->string('mime_type');
            $table->bigInteger('file_size');
            $table->string('path');
            $table->string('disk')->default('public');
            $table->string('alt_text')->nullable();
            $table->string('title')->nullable();
            $table->string('category')->default('general');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // Blog Posts
        Schema::create('blog_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->string('title_de');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->text('excerpt_de')->nullable();
            $table->longText('content')->nullable();
            $table->longText('content_de')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('category')->nullable();
            $table->string('tags')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->timestamps();
        });

        // Wishlist
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->foreignId('tour_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishlists');
        Schema::dropIfExists('blog_posts');
        Schema::dropIfExists('media_files');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('tour_accommodations');
        Schema::dropIfExists('tour_faqs');
        Schema::dropIfExists('tour_itineraries');
        Schema::dropIfExists('tour_exclusions');
        Schema::dropIfExists('tour_inclusions');
        Schema::dropIfExists('tour_galleries');
        Schema::dropIfExists('tours');
        Schema::dropIfExists('tour_categories');
    }
};
