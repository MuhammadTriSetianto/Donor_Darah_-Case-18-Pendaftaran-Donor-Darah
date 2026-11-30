<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $t) {
            $t->id();
            $t->uuid('request_number')->unique();
            $t->foreignId('requester_id')->constrained('users');
            $t->foreignId('blood_center_id')->constrained();
            $t->foreignId('hospital_id')->constrained();
            $t->foreignId('blood_component_id')->constrained();
            $t->string('blood_group', 2);
            $t->string('rhesus', 8);
            $t->unsignedInteger('quantity');
            $t->string('requester_relation', 20);
            $t->string('requested_urgency', 20);
            $t->string('verified_urgency', 20)->nullable();
            $t->text('notes')->nullable();
            $t->string('status', 24)->default('draft');
            $t->unsignedInteger('revision')->default(1);
            $t->foreignId('verified_by')->nullable()->constrained('users');
            $t->timestamp('verified_at')->nullable();
            $t->timestamp('fulfilled_at')->nullable();
            $t->timestamps();
            $t->index(['blood_center_id', 'status']);
        });
        Schema::create('blood_request_documents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('blood_request_id')->constrained();
            $t->foreignId('uploaded_by')->constrained('users');
            $t->string('private_path');
            $t->string('mime_type');
            $t->unsignedInteger('size');
            $t->string('verification_status', 24)->default('pending');
            $t->foreignId('verified_by')->nullable()->constrained('users');
            $t->timestamp('verified_at')->nullable();
            $t->timestamps();
        });
        Schema::create('blood_request_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('blood_request_id')->constrained();
            $t->foreignId('actor_id')->constrained('users');
            $t->string('status', 24);
            $t->text('reason')->nullable();
            $t->timestamp('created_at');
        });
        Schema::create('stock_allocations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('blood_request_id')->unique()->constrained();
            $t->foreignId('blood_stock_id')->constrained();
            $t->unsignedInteger('quantity');
            $t->string('status', 16);
            $t->foreignId('reserved_by')->constrained('users');
            $t->timestamp('reserved_at');
            $t->timestamp('released_at')->nullable();
            $t->timestamp('handed_over_at')->nullable();
        });
        Schema::table('stock_movements', fn (Blueprint $t) => $t->foreignId('stock_allocation_id')->nullable()->constrained());
    }

    public function down(): void
    {
        Schema::table('stock_movements', fn (Blueprint $t) => $t->dropConstrainedForeignId('stock_allocation_id'));
        foreach (['stock_allocations', 'blood_request_events', 'blood_request_documents', 'blood_requests'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
