<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('password_reset_requests', function (Blueprint $table) {
            $table->ulid('reset_request_id')->primary();
            $table->foreignUlid('user_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->string('email', 255);
            $table->string('status', 20)->default('pending');
            $table->foreignUlid('reviewed_by')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_reset_requests');
    }
};
