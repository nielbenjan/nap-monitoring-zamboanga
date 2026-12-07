<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach ([
            ['OLT-X7', 'X7', 7, 'Seven-slot OLT with 16 ports per slot.'],
            ['OLT-X2', 'X2', 2, 'Two-slot OLT with 16 ports per slot.'],
        ] as [$code, $model, $slots, $description]) {
            $attributes = [
                'device_code' => $code,
                'manufacturer' => 'Generic',
                'device_model' => $model,
                'description' => $description,
                'default_total_frames' => 1,
                'default_slots_per_frame' => $slots,
                'default_ports_per_slot' => 16,
                'slot_numbering' => 'zero-based',
                'status' => 'ACTIVE',
                'updated_at' => now(),
                'created_at' => now(),
            ];

            $existingDevice = DB::table('devices')->where('device_code', $code)->exists();

            if ($existingDevice) {
                DB::table('devices')->where('device_code', $code)->update($attributes);
            } else {
                DB::table('devices')->insert(['device_id' => (string) Str::ulid(), ...$attributes]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $assignedDevices = DB::table('olts')->whereIn('device_id', function ($query): void {
            $query->select('device_id')->from('devices')->whereIn('device_code', ['OLT-X7', 'OLT-X2']);
        })->exists();

        if ($assignedDevices) {
            throw new RuntimeException('X7 and X2 device models are in use and cannot be removed.');
        }

        DB::table('devices')->whereIn('device_code', ['OLT-X7', 'OLT-X2'])->delete();
    }
};
