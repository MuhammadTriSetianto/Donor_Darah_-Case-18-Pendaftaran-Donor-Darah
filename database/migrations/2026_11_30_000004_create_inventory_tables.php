<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blood_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_center_id')->constrained();
            $table->foreignId('blood_component_id')->constrained();
            $table->string('blood_group', 2);
            $table->string('rhesus', 8);
            $table->unsignedInteger('available_quantity')->default(0);
            $table->unsignedInteger('reserved_quantity')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamp('last_updated_at');
            $table->unique(['blood_center_id', 'blood_component_id', 'blood_group', 'rhesus'], 'stock_identity');
        });
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_stock_id')->constrained();
            $table->foreignId('actor_id')->constrained('users');
            $table->string('movement_type', 32);
            $table->integer('available_delta');
            $table->integer('reserved_delta')->default(0);
            $table->string('reason');
            $table->string('reference', 100);
            $table->char('idempotency_key', 64)->unique();
            $table->timestamp('occurred_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('blood_stocks');
    }
};
