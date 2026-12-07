<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->ulid('audit_id')->primary();
            $table->foreignUlid('user_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->string('action', 32);
            $table->string('auditable_type', 120);
            $table->string('auditable_id', 64);
            $table->string('subject_label')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['created_at', 'action'], 'audit_logs_created_action_idx');
            $table->index(['auditable_type', 'auditable_id'], 'audit_logs_subject_idx');
            $table->index(['user_id', 'created_at'], 'audit_logs_user_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
