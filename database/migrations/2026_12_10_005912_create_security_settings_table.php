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
        Schema::create('security_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('numeric_captcha_enabled')->default(false);
            $table->unsignedSmallInteger('session_timeout_minutes')->default(120);
            $table->unsignedTinyInteger('password_min_length')->default(12);
            $table->boolean('password_require_uppercase')->default(false);
            $table->boolean('password_require_lowercase')->default(false);
            $table->boolean('password_require_number')->default(false);
            $table->boolean('password_require_symbol')->default(false);
            $table->boolean('two_factor_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('security_settings');
    }
};
