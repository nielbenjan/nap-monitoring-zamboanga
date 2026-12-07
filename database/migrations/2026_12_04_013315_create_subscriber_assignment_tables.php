<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriber_modem_assignments', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('subscriber_id')->constrained('subscribers', 'subscriber_id')->cascadeOnDelete();
            $table->foreignUlid('modem_id')->constrained('modems', 'id')->restrictOnDelete();
            $table->timestamp('released_at')->nullable()->index();
            $table->timestamps();
            $table->unique(['subscriber_id', 'modem_id']);
            $table->index(['modem_id', 'released_at']);
        });

        Schema::create('subscriber_package_assignments', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('subscriber_id')->constrained('subscribers', 'subscriber_id')->cascadeOnDelete();
            $table->foreignUlid('package_id')->constrained('packages', 'package_id')->restrictOnDelete();
            $table->timestamps();
            $table->unique(['subscriber_id', 'package_id']);
            $table->index('package_id');
        });

        $now = now();

        DB::table('subscribers')
            ->whereNotNull('modem_id')
            ->orderBy('subscriber_id')
            ->get(['subscriber_id', 'modem_id'])
            ->each(fn (object $subscriber) => DB::table('subscriber_modem_assignments')->insert([
                'id' => (string) Str::ulid(),
                'subscriber_id' => $subscriber->subscriber_id,
                'modem_id' => $subscriber->modem_id,
                'released_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]));

        DB::table('subscribers')
            ->whereNotNull('package_id')
            ->orderBy('subscriber_id')
            ->get(['subscriber_id', 'package_id'])
            ->each(fn (object $subscriber) => DB::table('subscriber_package_assignments')->insert([
                'id' => (string) Str::ulid(),
                'subscriber_id' => $subscriber->subscriber_id,
                'package_id' => $subscriber->package_id,
                'created_at' => $now,
                'updated_at' => $now,
            ]));
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriber_package_assignments');
        Schema::dropIfExists('subscriber_modem_assignments');
    }
};
