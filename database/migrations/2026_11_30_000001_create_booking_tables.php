<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('blood_center_id')->constrained()->restrictOnDelete();
            $t->foreignId('created_by')->constrained('users');
            $t->string('title', 150);
            $t->string('event_type', 20);
            $t->string('location');
            $t->dateTime('start_at')->index();
            $t->dateTime('end_at');
            $t->unsignedInteger('capacity');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('donation_registrations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donation_schedule_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->uuid('registration_number')->unique();
            $t->string('status', 20);
            $t->foreignId('verified_by')->nullable()->constrained('users');
            $t->timestamp('verified_at')->nullable();
            $t->unsignedInteger('queue_number')->nullable();
            $t->timestamps();
            $t->unique(['donation_schedule_id', 'user_id'], 'booking_user_unique');
            $t->unique(['donation_schedule_id', 'queue_number'], 'booking_queue_unique');
        });
        Schema::create('booking_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('donation_registration_id')->constrained();
            $t->foreignId('actor_id')->constrained('users');
            $t->string('status', 20);
            $t->string('reason')->nullable();
            $t->timestamp('created_at');
        });
        Schema::create('notifications', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('type');
            $t->morphs('notifiable');
            $t->text('data');
            $t->timestamp('read_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['notifications', 'booking_events', 'donation_registrations', 'donation_schedules'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
