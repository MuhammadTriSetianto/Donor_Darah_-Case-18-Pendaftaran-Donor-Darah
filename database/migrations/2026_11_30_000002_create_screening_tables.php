<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['health_screenings', 'informed_consents'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->foreignId('booking_event_id')->constrained();
                $table->foreignId('actor_id')->constrained('users');
                $table->unsignedInteger('revision');
                $table->string('version', 32);
                $table->string('status', 24);
                if ($name === 'health_screenings') {
                    $table->text('answers');
                    $table->text('review_note')->nullable();
                }
                $table->timestamps();
                $table->unique(['booking_event_id', 'revision']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('informed_consents');
        Schema::dropIfExists('health_screenings');
    }
};
