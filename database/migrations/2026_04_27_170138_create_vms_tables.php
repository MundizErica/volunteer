<?php
// 2024_01_01_000001_create_vms_tables.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // USERS
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('role')->default('applicant');        // admin | volunteer | applicant
            $table->string('organization')->nullable();
            $table->string('skill')->nullable();
            $table->string('availability')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('Pending');        // Active | Pending | Inactive | Rejected
            $table->decimal('hours', 8, 1)->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        // SHIFTS
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('date');
            $table->string('time')->nullable();
            $table->string('location')->nullable();
            $table->unsignedInteger('slots')->default(5);
            $table->string('skill')->nullable();
            $table->text('description')->nullable();
            $table->string('group')->nullable();
            $table->timestamps();
        });

        Schema::create('shift_volunteer', function (Blueprint $table) {
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->foreignId('volunteer_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['shift_id', 'volunteer_id']);
        });

        Schema::create('shift_preferences', function (Blueprint $table) {
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->foreignId('volunteer_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['shift_id', 'volunteer_id']);
        });

        // OPPORTUNITIES
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->string('date')->nullable();
            $table->string('skill')->nullable();
            $table->unsignedInteger('slots_needed')->default(10);
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('opportunity_applications', function (Blueprint $table) {
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('volunteer_id')->constrained('users')->cascadeOnDelete();
            $table->primary(['opportunity_id', 'volunteer_id']);
        });

        // ANNOUNCEMENTS
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('body');
            $table->string('type')->default('info');
            $table->string('target')->default('all');
            $table->foreignId('sent_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('announcement_reads', function (Blueprint $table) {
            $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->primary(['announcement_id', 'user_id']);
        });

        // HOURS LOG
        Schema::create('hours_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('volunteer_id')->constrained('users')->cascadeOnDelete();
            $table->string('activity');
            $table->decimal('hours', 5, 1);
            $table->date('logged_date');
            $table->string('logged_by')->default('admin');
            $table->timestamps();
        });

        // DONATIONS
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('donor_name')->default('Anonymous');
            $table->decimal('amount', 10, 2);
            $table->text('message')->nullable();
            $table->string('source')->default('public');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        // SESSIONS (for SESSION_DRIVER=database if needed)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // CACHE
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('hours_log');
        Schema::dropIfExists('announcement_reads');
        Schema::dropIfExists('announcements');
        Schema::dropIfExists('opportunity_applications');
        Schema::dropIfExists('opportunities');
        Schema::dropIfExists('shift_preferences');
        Schema::dropIfExists('shift_volunteer');
        Schema::dropIfExists('shifts');
        Schema::dropIfExists('users');
    }
};
