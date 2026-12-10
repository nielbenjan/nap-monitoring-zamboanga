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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_locked')->default(false);
            $table->unsignedTinyInteger('login_failed_attempts')->default(0);
            $table->timestamp('login_locked_until')->nullable();
        });

        $subscriberRole = DB::table('roles')->where('role_key', 'SUBSCRIBER')->first();

        if ($subscriberRole) {
            $permissions = json_decode((string) $subscriberRole->permissions, true);
            $permissions = is_array($permissions) ? $permissions : [];
            $permissions = array_values(array_unique(array_merge($permissions, [
                'subscriber_dashboard',
                'subscriber_packages',
                'subscriber_profile',
            ])));

            DB::table('roles')->where('role_key', 'SUBSCRIBER')->update([
                'permissions' => json_encode($permissions),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_locked', 'login_failed_attempts', 'login_locked_until']);
        });
    }
};
