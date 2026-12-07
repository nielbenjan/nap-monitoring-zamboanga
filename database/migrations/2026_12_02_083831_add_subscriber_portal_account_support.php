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
        Schema::table('users', function (Blueprint $table): void {
            $table->foreignUlid('subscriber_id')->nullable()->unique()->after('department_id')
                ->constrained('subscribers', 'subscriber_id')->nullOnDelete();
        });

        DB::table('roles')->updateOrInsert(['role_key' => 'SUBSCRIBER'], [
            'name' => 'Subscriber',
            'description' => 'Self-service access to the subscriber account and available packages.',
            'permissions' => json_encode([]),
            'is_system' => true,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('users')->where('role', 'SUBSCRIBER')->exists()) {
            throw new RuntimeException('Subscriber portal accounts must be removed before this migration can be rolled back.');
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['subscriber_id']);
            $table->dropUnique(['subscriber_id']);
            $table->dropColumn('subscriber_id');
        });

        DB::table('roles')->where('role_key', 'SUBSCRIBER')->delete();
    }
};
