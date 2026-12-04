<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriber_package_assignments', function (Blueprint $table): void {
            $table->foreignUlid('modem_id')->nullable()->after('package_id')->constrained('modems', 'id')->nullOnDelete();
            $table->index('modem_id');
        });

        DB::table('subscriber_package_assignments')
            ->join('subscribers', 'subscribers.subscriber_id', '=', 'subscriber_package_assignments.subscriber_id')
            ->whereNotNull('subscribers.modem_id')
            ->update(['subscriber_package_assignments.modem_id' => DB::raw('subscribers.modem_id')]);
    }

    public function down(): void
    {
        Schema::table('subscriber_package_assignments', function (Blueprint $table): void {
            $table->dropForeign(['modem_id']);
            $table->dropIndex(['modem_id']);
            $table->dropColumn('modem_id');
        });
    }
};
