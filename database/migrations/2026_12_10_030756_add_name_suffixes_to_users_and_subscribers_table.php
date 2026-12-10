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
            $table->string('name_suffix', 10)->nullable()->after('name');
        });

        Schema::table('subscribers', function (Blueprint $table): void {
            $table->string('name_suffix', 10)->nullable()->after('subscriber_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscribers', function (Blueprint $table): void {
            $table->dropColumn('name_suffix');
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('name_suffix');
        });
    }
};
