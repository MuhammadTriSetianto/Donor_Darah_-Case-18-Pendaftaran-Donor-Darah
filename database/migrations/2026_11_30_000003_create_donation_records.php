<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_examinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_event_id')->constrained();
            $table->foreignId('health_screening_id')->constrained();
            $table->foreignId('examined_by')->constrained('users');
            $table->text('measurements');
            $table->string('decision', 20);
            $table->text('reason');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        Schema::create('blood_donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_registration_id')->unique()->constrained();
            $table->foreignId('medical_examination_id')->constrained();
            $table->foreignId('informed_consent_id')->constrained();
            $table->foreignId('recorded_by')->constrained('users');
            $table->foreignId('verified_by')->nullable()->constrained('users');
            $table->string('status', 20);
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->unsignedInteger('volume_ml')->nullable();
            $table->text('symptoms')->nullable();
            $table->text('actions')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_donations');
        Schema::dropIfExists('medical_examinations');
    }
};
