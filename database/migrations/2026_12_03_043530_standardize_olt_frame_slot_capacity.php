<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('devices')
            ->whereIn('device_code', ['OLT-X7', 'OLT-X2'])
            ->update([
                'default_slots_per_frame' => 7,
                'default_ports_per_slot' => 16,
                'description' => 'Seven-slot frame with 16 ports per slot.',
                'updated_at' => now(),
            ]);

        DB::table('olts')
            ->update([
                'slots_per_frame' => 7,
                'ports_per_slot' => 16,
                'total_ports' => DB::raw('total_frames * 7 * 16'),
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('devices')
            ->where('device_code', 'OLT-X7')
            ->update([
                'default_slots_per_frame' => 7,
                'default_ports_per_slot' => 16,
                'description' => 'Seven-slot OLT with 16 ports per slot.',
                'updated_at' => now(),
            ]);

        DB::table('devices')
            ->where('device_code', 'OLT-X2')
            ->update([
                'default_slots_per_frame' => 2,
                'default_ports_per_slot' => 16,
                'description' => 'Two-slot OLT with 16 ports per slot.',
                'updated_at' => now(),
            ]);

        DB::table('olts')
            ->whereIn('device_id', DB::table('devices')->select('device_id')->where('device_code', 'OLT-X2'))
            ->update([
                'slots_per_frame' => 2,
                'ports_per_slot' => 16,
                'total_ports' => DB::raw('total_frames * 2 * 16'),
                'updated_at' => now(),
            ]);

        DB::table('olts')
            ->whereIn('device_id', DB::table('devices')->select('device_id')->where('device_code', 'OLT-X7'))
            ->update([
                'slots_per_frame' => 7,
                'ports_per_slot' => 16,
                'total_ports' => DB::raw('total_frames * 7 * 16'),
                'updated_at' => now(),
            ]);
    }
};
