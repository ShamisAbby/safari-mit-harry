<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_visits', function (Blueprint $table) {
            $table->id();
            $table->string('url', 500);
            $table->string('page_name', 300)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('referer', 500)->nullable();
            $table->string('session_id', 100)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('device', 20)->default('desktop'); // desktop, mobile, tablet
            $table->string('browser', 50)->nullable();
            $table->boolean('is_unique')->default(true); // unique per session per page
            $table->boolean('is_bot')->default(false);
            $table->timestamp('visited_at');
            $table->index(['visited_at']);
            $table->index(['url', 'visited_at']);
            $table->index(['session_id', 'url']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_visits');
    }
};
