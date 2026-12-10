<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('first_name', 80)->nullable()->after('name');
            $table->string('middle_name', 80)->nullable()->after('first_name');
            $table->string('last_name', 80)->nullable()->after('middle_name');
            $table->string('region')->nullable()->after('address');
            $table->string('province')->nullable()->after('region');
        });

        Schema::table('subscribers', function (Blueprint $table): void {
            $table->string('first_name', 32)->nullable()->after('subscriber_name');
            $table->string('middle_name', 32)->nullable()->after('first_name');
            $table->string('last_name', 32)->nullable()->after('middle_name');
            $table->string('region')->nullable()->after('subscriber_address');
            $table->string('province')->nullable()->after('region');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscribers', function (Blueprint $table): void {
            $table->dropColumn(['first_name', 'middle_name', 'last_name', 'region', 'province']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['first_name', 'middle_name', 'last_name', 'region', 'province']);
        });
    }
};
