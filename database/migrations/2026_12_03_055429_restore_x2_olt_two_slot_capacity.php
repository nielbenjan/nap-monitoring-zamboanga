<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $invalidLcpAssignmentsExist = DB::table('lcps')
            ->join('olts', 'lcps.olt_id', '=', 'olts.olt_id')
            ->join('devices', 'olts.device_id', '=', 'devices.device_id')
            ->where('devices.device_code', 'OLT-X2')
            ->whereNull('lcps.deleted_at')
            ->where('lcps.slot', '>', 2)
            ->exists();

        if ($invalidLcpAssignmentsExist) {
            throw new RuntimeException('An active LCP is assigned above slot 2 on an X2 OLT. Move it to slot 1 or 2 before applying this migration.');
        }

        DB::table('devices')
            ->where('device_code', 'OLT-X2')
            ->update([
                'default_slots_per_frame' => 2,
                'default_ports_per_slot' => 16,
                'description' => 'Two-slot frame with 16 ports per slot.',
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('devices')
            ->where('device_code', 'OLT-X2')
            ->update([
                'default_slots_per_frame' => 7,
                'default_ports_per_slot' => 16,
                'description' => 'Seven-slot frame with 16 ports per slot.',
                'updated_at' => now(),
            ]);

        DB::table('olts')
            ->whereIn('device_id', DB::table('devices')->select('device_id')->where('device_code', 'OLT-X2'))
            ->update([
                'slots_per_frame' => 7,
                'ports_per_slot' => 16,
                'total_ports' => DB::raw('total_frames * 7 * 16'),
                'updated_at' => now(),
            ]);
    }
};
