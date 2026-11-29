<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL DDL is not transactional. Resume completed table steps after a failure.
        $create = function (string $table, Closure $definition): void {
            if (! Schema::hasTable($table)) {
                Schema::create($table, $definition);
            }
        };
        if (! Schema::hasColumn('users', 'session_version')) {
            Schema::table('users', function (Blueprint $table) {
                $table->unsignedInteger('session_version')->default(0);
            });
        }
        $create('donor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('region_id')->nullable()->constrained()->restrictOnDelete();
            $table->text('blood_group')->nullable();
            $table->text('rhesus')->nullable();
            $table->text('self_reported_last_donation_at')->nullable();
            $table->text('verified_blood_group')->nullable();
            $table->text('verified_rhesus')->nullable();
            $table->foreignId('blood_type_verified_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('blood_type_verified_at')->nullable();
            $table->timestamps();
        });
        $create('staff_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('blood_center_id')->constrained()->restrictOnDelete();
            $table->timestamp('active_from');
            $table->timestamp('active_to')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['user_id', 'blood_center_id']);
        });
        $create('staff_assignment_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_assignment_id')->constrained()->restrictOnDelete();
            $table->string('permission', 64);
            $table->unique(['staff_assignment_id', 'permission'], 'assignment_permission_unique');
        });
        if (! Schema::hasIndex('staff_assignment_permissions', 'assignment_permission_unique')) {
            Schema::table('staff_assignment_permissions', fn (Blueprint $table) => $table->unique(['staff_assignment_id', 'permission'], 'assignment_permission_unique'));
        }
        if (! collect(Schema::getForeignKeys('staff_assignment_permissions'))->contains(fn ($key) => $key['columns'] === ['staff_assignment_id'])) {
            Schema::table('staff_assignment_permissions', fn (Blueprint $table) => $table->foreign('staff_assignment_id')->references('id')->on('staff_assignments')->restrictOnDelete());
        }
        $create('staff_assignment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_assignment_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('action', 32);
            $table->text('reason');
            $table->json('previous_permissions');
            $table->json('permissions');
            $table->timestamp('created_at');
        });
        $create('blood_components', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name', 150);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        $create('account_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_id')->constrained('users')->restrictOnDelete();
            $table->string('old_status', 32);
            $table->string('new_status', 32);
            $table->text('reason');
            $table->timestamp('created_at');
        });
        $create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('action', 100);
            $table->string('entity_type', 64);
            $table->unsignedBigInteger('entity_id');
            $table->foreignId('scope_center_id')->nullable()->constrained('blood_centers')->restrictOnDelete();
            $table->json('safe_metadata');
            $table->timestamp('created_at');
            $table->index(['entity_type', 'entity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('account_status_histories');
        Schema::dropIfExists('blood_components');
        Schema::dropIfExists('staff_assignment_histories');
        Schema::dropIfExists('staff_assignment_permissions');
        Schema::dropIfExists('staff_assignments');
        Schema::dropIfExists('donor_profiles');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('session_version'));
    }
};
