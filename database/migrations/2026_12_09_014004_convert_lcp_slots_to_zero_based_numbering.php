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
        DB::table('lcps')->where('slot', '>', 0)->increment('slot', 100);
        DB::table('lcps')->where('slot', '>', 100)->decrement('slot', 101);
        DB::table('devices')
            ->whereIn('device_code', ['OLT-X7', 'OLT-X2'])
            ->update(['slot_numbering' => 'zero-based', 'updated_at' => now()]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('lcps')->increment('slot', 100);
        DB::table('lcps')->decrement('slot', 99);
        DB::table('devices')
            ->whereIn('device_code', ['OLT-X7', 'OLT-X2'])
            ->update(['slot_numbering' => 'one-based', 'updated_at' => now()]);
    }
};
