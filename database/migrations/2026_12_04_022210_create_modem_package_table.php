<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modem_package', function (Blueprint $table): void {
            $table->foreignUlid('modem_id')->constrained('modems', 'id')->cascadeOnDelete();
            $table->foreignUlid('package_id')->constrained('packages', 'package_id')->cascadeOnDelete();
            $table->primary(['modem_id', 'package_id']);
            $table->index('package_id');
        });

        $packageIds = DB::table('packages')->where('status', true)->whereNull('deleted_at')->pluck('package_id');
        DB::table('modems')
            ->whereIn('status', ['Available', 'In Use'])
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->chunkById(100, function ($modems) use ($packageIds): void {
                $assignments = [];

                foreach ($modems as $modem) {
                    foreach ($packageIds as $packageId) {
                        $assignments[] = ['modem_id' => $modem->id, 'package_id' => $packageId];
                    }
                }

                if ($assignments !== []) {
                    DB::table('modem_package')->insert($assignments);
                }
            }, 'id');
    }

    public function down(): void
    {
        Schema::dropIfExists('modem_package');
    }
};
