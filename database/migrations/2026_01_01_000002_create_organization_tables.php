<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 120)->unique();
            $table->longText('value')->nullable();
            $table->string('group', 64)->default('general')->index();
            $table->string('type', 32)->default('text');
            $table->string('label', 160)->nullable();
            $table->timestamps();
        });

        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('slug', 160)->unique();
            $table->string('short_name', 64)->nullable();
            $table->string('tagline', 255)->nullable();
            $table->text('description');
            $table->json('focus_areas')->nullable();
            $table->string('icon', 64)->default('layers');
            $table->string('banner_path', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('cabinet_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->string('name', 160);
            $table->string('nim', 32)->nullable();
            $table->string('position', 120);
            $table->string('tier', 32)->default('anggota')->index();
            $table->string('period', 32)->default('2026/2027')->index();
            $table->string('photo_path', 255)->nullable();
            $table->text('bio')->nullable();
            $table->string('study_program', 120)->nullable();
            $table->string('batch_year', 16)->nullable();
            $table->string('instagram', 120)->nullable();
            $table->string('linkedin', 160)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('work_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->string('title', 191);
            $table->string('slug', 191)->unique();
            $table->text('summary');
            $table->longText('description');
            $table->text('objectives')->nullable();
            $table->string('target_audience', 191)->nullable();
            $table->string('status', 32)->default('planned')->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('location', 191)->nullable();
            $table->string('cover_path', 255)->nullable();
            $table->text('documentation_notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('news_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 191);
            $table->string('slug', 191)->unique();
            $table->string('category', 64)->default('Berita')->index();
            $table->text('excerpt');
            $table->longText('content');
            $table->string('thumbnail_path', 255)->nullable();
            $table->string('status', 32)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_program_id')->nullable()->constrained('work_programs')->nullOnDelete();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->string('title', 191);
            $table->string('category', 64)->default('Kegiatan')->index();
            $table->text('caption')->nullable();
            $table->string('image_path', 255);
            $table->date('event_date')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('aspirations', function (Blueprint $table) {
            $table->id();
            $table->string('tracking_code', 32)->unique();
            $table->string('sender_name', 160)->nullable();
            $table->string('sender_nim', 32)->nullable();
            $table->string('sender_email', 160)->nullable();
            $table->string('study_program', 120)->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->string('category', 64)->default('Organisasi')->index();
            $table->string('subject', 191);
            $table->text('message');
            $table->string('status', 32)->default('baru')->index();
            $table->text('admin_response')->nullable();
            $table->foreignId('responded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 160);
            $table->string('email', 160);
            $table->string('subject', 191);
            $table->text('message');
            $table->string('status', 32)->default('unread')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('aspirations');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('news_posts');
        Schema::dropIfExists('work_programs');
        Schema::dropIfExists('cabinet_members');
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('organization_settings');
    }
};
