<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_runs', function (Blueprint $table): void {
            $table->ulid('report_run_id')->primary();
            $table->foreignUlid('user_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->string('period', 12);
            $table->date('reference_date');
            $table->date('period_start');
            $table->date('period_end');
            $table->json('metrics');
            $table->timestamps();

            $table->index(['period', 'period_start', 'period_end'], 'report_runs_period_dates_idx');
            $table->index(['created_at'], 'report_runs_created_at_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_runs');
    }
};
