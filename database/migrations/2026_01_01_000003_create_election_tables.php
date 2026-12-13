<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('election_periods', function (Blueprint $table) {
            $table->id();
            $table->string('title', 191);
            $table->string('slug', 191)->unique();
            $table->string('period_label', 64);
            $table->text('description')->nullable();
            $table->longText('voting_guide')->nullable();
            $table->longText('announcement_text')->nullable();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('status', 32)->default('draft')->index();
            $table->boolean('is_current')->default(false)->index();
            $table->boolean('results_published')->default(false);
            $table->boolean('alternative_verification_enabled')->default(true);
            $table->text('alternative_verification_notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_period_id')->constrained('election_periods')->cascadeOnDelete();
            $table->unsignedSmallInteger('order_number');
            $table->string('pair_tagline', 191)->nullable();
            $table->string('chair_name', 160);
            $table->string('chair_nim', 32)->nullable();
            $table->string('chair_study_program', 120)->nullable();
            $table->string('chair_photo_path', 255)->nullable();
            $table->string('vice_name', 160);
            $table->string('vice_nim', 32)->nullable();
            $table->string('vice_study_program', 120)->nullable();
            $table->string('vice_photo_path', 255)->nullable();
            $table->longText('vision');
            $table->longText('mission');
            $table->longText('work_programs');
            $table->text('biography')->nullable();
            $table->timestamps();

            $table->unique(['election_period_id', 'order_number']);
        });

        // Voter roster and participation state — NEVER linked to candidate_id or votes
        Schema::create('voters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_period_id')->constrained('election_periods')->cascadeOnDelete();
            $table->string('nim', 32);
            $table->string('name', 160);
            $table->string('study_program', 120);
            $table->string('batch_year', 16)->nullable();
            $table->string('email', 160)->nullable();
            $table->boolean('is_email_verified')->default(true);
            $table->boolean('is_eligible')->default(true);
            $table->string('verification_status', 32)->default('pending')->index();
            $table->timestamp('verified_at')->nullable();
            $table->boolean('has_voted')->default(false);
            $table->timestamp('voted_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['election_period_id', 'nim']);
            $table->index(['election_period_id', 'has_voted', 'is_eligible'], 'voters_participation_idx');
        });

        Schema::create('voter_otps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voter_id')->constrained('voters')->cascadeOnDelete();
            $table->foreignId('election_period_id')->constrained('election_periods')->cascadeOnDelete();
            $table->string('channel', 32)->default('email_otp');
            $table->string('code_hash', 128);
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->unsignedTinyInteger('max_attempts')->default(5);
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->foreignId('issued_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('issue_reason', 255)->nullable();
            $table->string('request_ip_hash', 64)->nullable();
            $table->timestamps();

            $table->index(['voter_id', 'channel', 'expires_at']);
        });

        Schema::create('voter_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voter_id')->constrained('voters')->cascadeOnDelete();
            $table->foreignId('election_period_id')->constrained('election_periods')->cascadeOnDelete();
            $table->string('token_hash', 128)->unique();
            $table->string('verification_method', 32)->default('email_otp');
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent_hash', 64)->nullable();
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->index(['voter_id', 'election_period_id']);
        });

        // Database-level 1-vote-per-voter enforcement without any link to candidate or vote row
        Schema::create('voter_participations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_period_id')->constrained('election_periods')->cascadeOnDelete();
            $table->foreignId('voter_id')->constrained('voters')->cascadeOnDelete();
            $table->string('verification_method', 32)->default('email_otp');
            $table->timestamp('participated_at');
            $table->timestamps();

            $table->unique(['election_period_id', 'voter_id']);
        });

        // Anonymous ballot box — intentionally zero foreign key or reference to voter_id / nim / session
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('election_period_id')->constrained('election_periods')->cascadeOnDelete();
            $table->foreignId('candidate_id')->constrained('candidates')->cascadeOnDelete();
            $table->string('receipt_hash', 64)->unique();
            $table->timestamp('cast_bucket_at')->nullable();
            $table->timestamps();

            $table->index(['election_period_id', 'candidate_id']);
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_type', 32)->default('system');
            $table->string('actor_identifier', 160)->nullable();
            $table->string('action', 120)->index();
            $table->string('subject_type', 120)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->text('description');
            $table->json('metadata')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('votes');
        Schema::dropIfExists('voter_participations');
        Schema::dropIfExists('voter_sessions');
        Schema::dropIfExists('voter_otps');
        Schema::dropIfExists('voters');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('election_periods');
    }
};
