<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table): void {
            $table->string('role_key', 50)->collation('utf8mb4_unicode_ci')->primary();
            $table->string('name', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->boolean('is_system')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('roles')->insert([
            ['role_key' => 'ADMIN', 'name' => 'Network administrator', 'description' => 'Full access to network operations and role management.', 'is_system' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['role_key' => 'MANAGER', 'name' => 'Network manager', 'description' => 'Manage network operations and subscriber services.', 'is_system' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['role_key' => 'OPERATOR', 'name' => 'Network operator', 'description' => 'Operate network equipment and subscriber services.', 'is_system' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['role_key' => 'VIEWER', 'name' => 'Network viewer', 'description' => 'View network and subscriber information.', 'is_system' => true, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 50)->default('VIEWER')->change();
            $table->foreign('role')->references('role_key')->on('roles')->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $hasCustomAssignments = DB::table('users')->whereNotIn('role', ['ADMIN', 'MANAGER', 'OPERATOR', 'VIEWER'])->exists();

        if ($hasCustomAssignments) {
            throw new RuntimeException('Custom role assignments must be removed before this migration can be rolled back.');
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['role']);
            $table->enum('role', ['ADMIN', 'MANAGER', 'OPERATOR', 'VIEWER'])->default('VIEWER')->change();
        });

        Schema::dropIfExists('roles');
    }
};
