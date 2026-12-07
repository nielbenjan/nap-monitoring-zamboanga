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
            ->select([
                'subscriber_package_assignments.id as assignment_id',
                'subscribers.modem_id',
            ])
            ->orderBy('subscriber_package_assignments.id')
            ->chunkById(500, function ($assignments): void {
                foreach ($assignments as $assignment) {
                    DB::table('subscriber_package_assignments')
                        ->where('id', $assignment->assignment_id)
                        ->update(['modem_id' => $assignment->modem_id]);
                }
            }, 'subscriber_package_assignments.id', 'assignment_id');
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
