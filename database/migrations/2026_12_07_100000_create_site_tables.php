<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Texts and images that are not lists (hero, about, contact details, SEO...).
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 60);
            $table->string('key', 80);
            $table->text('value')->nullable();
            $table->timestamps();

            $table->unique(['group', 'key']);
        });

        Schema::create('site_services', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('summary', 255);
            $table->text('description')->nullable();
            $table->string('icon', 40)->nullable();
            $table->string('image', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Previous events shown in the portfolio (separate from the internal events).
        Schema::create('site_events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 180)->unique();
            $table->string('type', 60)->nullable();
            $table->date('event_date')->nullable();
            $table->string('location', 120)->nullable();
            $table->string('summary', 255);
            $table->text('description')->nullable();
            $table->string('cover', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('site_event_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_event_id')->constrained('site_events')->cascadeOnDelete();
            $table->string('image', 255);
            $table->string('caption', 200)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('site_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('role', 120)->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('comment');
            $table->foreignId('site_event_id')->nullable()->constrained('site_events')->nullOnDelete();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Messages from the Contact us form.
        Schema::create('site_contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150);
            $table->string('phone', 20)->nullable();
            $table->string('subject', 150)->nullable();
            $table->text('message');
            $table->string('status', 20)->default('new')->index(); // new, open, replied, closed
            $table->string('ip', 45)->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->timestamps();
        });

        // Admin replies (each one is emailed to the sender).
        Schema::create('site_contact_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('site_contact_message_id')->constrained('site_contact_messages')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->timestamp('sent_at')->nullable();
            $table->string('error', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_contact_replies');
        Schema::dropIfExists('site_contact_messages');
        Schema::dropIfExists('site_reviews');
        Schema::dropIfExists('site_event_photos');
        Schema::dropIfExists('site_events');
        Schema::dropIfExists('site_services');
        Schema::dropIfExists('site_settings');
    }
};
