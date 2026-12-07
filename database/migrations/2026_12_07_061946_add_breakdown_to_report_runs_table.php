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
        Schema::table('report_runs', function (Blueprint $table): void {
            $table->json('breakdown')->after('metrics');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('report_runs', function (Blueprint $table): void {
            $table->dropColumn('breakdown');
        });
    }
};
