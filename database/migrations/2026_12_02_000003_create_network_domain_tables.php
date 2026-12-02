<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table): void {
            $table->ulid('department_id')->primary();
            $table->string('name', 100)->unique();
            $table->string('code', 50)->unique();
            $table->string('description', 255)->nullable();
            $table->string('status', 20)->default('ACTIVE')->index();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->foreignUlid('department_id')->nullable()->after('role')
                ->constrained('departments', 'department_id')->nullOnDelete();
        });

        Schema::create('devices', function (Blueprint $table): void {
            $table->ulid('device_id')->primary();
            $table->string('device_code', 50)->unique();
            $table->string('manufacturer', 100);
            $table->string('device_model', 100);
            $table->string('description', 255)->nullable();
            $table->unsignedSmallInteger('default_total_frames')->nullable();
            $table->unsignedSmallInteger('default_slots_per_frame')->nullable();
            $table->unsignedSmallInteger('default_ports_per_slot')->nullable();
            $table->string('slot_numbering', 20)->nullable();
            $table->string('status', 20)->default('ACTIVE')->index();
            $table->timestamps();
        });

        Schema::create('modems', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('serial_number', 50)->nullable()->unique();
            $table->string('model', 100)->nullable();
            $table->string('mac_address', 17)->nullable()->unique();
            $table->string('ip_address', 45)->nullable();
            $table->string('status', 30)->default('Available')->index();
            $table->string('current_location', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('packages', function (Blueprint $table): void {
            $table->ulid('package_id')->primary();
            $table->string('name', 255)->unique();
            $table->string('speed', 255);
            $table->decimal('price', 10, 2)->default(0);
            $table->text('description')->nullable();
            $table->boolean('status')->default(true)->index();
            $table->foreignUlid('user_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignUlid('updated_by')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('olts', function (Blueprint $table): void {
            $table->ulid('olt_id')->primary();
            $table->string('olt_name', 100)->unique();
            $table->foreignUlid('device_id')->nullable()->constrained('devices', 'device_id')->nullOnDelete();
            $table->string('olt_ip', 50)->unique();
            $table->string('location', 255);
            $table->unsignedSmallInteger('total_frames');
            $table->unsignedSmallInteger('slots_per_frame');
            $table->unsignedSmallInteger('ports_per_slot');
            $table->unsignedInteger('total_ports');
            $table->string('status', 20)->default('ACTIVE')->index();
            $table->foreignUlid('user_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignUlid('updated_by')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'created_at']);
        });

        Schema::create('lcps', function (Blueprint $table): void {
            $table->ulid('lcp_id')->primary();
            $table->foreignUlid('olt_id')->constrained('olts', 'olt_id')->restrictOnDelete();
            $table->unsignedSmallInteger('frame');
            $table->unsignedSmallInteger('slot');
            $table->unsignedSmallInteger('port');
            $table->string('lcp_name', 100);
            $table->string('address', 255)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->unsignedSmallInteger('max_naps');
            $table->string('status', 20)->default('ACTIVE')->index();
            $table->foreignUlid('user_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignUlid('updated_by')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['olt_id', 'frame', 'slot', 'port']);
            $table->index(['status', 'created_at']);
        });

        Schema::create('naps', function (Blueprint $table): void {
            $table->ulid('nap_id')->primary();
            $table->foreignUlid('lcp_id')->constrained('lcps', 'lcp_id')->restrictOnDelete();
            $table->unsignedInteger('nap_number');
            $table->string('nap_name', 100);
            $table->unsignedSmallInteger('lcp_port');
            $table->string('address', 255)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->unsignedInteger('max_subscribers');
            $table->string('status', 20)->default('ACTIVE')->index();
            $table->foreignUlid('user_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->foreignUlid('updated_by')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['lcp_id', 'nap_number']);
            $table->unique(['lcp_id', 'lcp_port']);
            $table->index(['status', 'created_at']);
        });

        Schema::create('subscribers', function (Blueprint $table): void {
            $table->ulid('subscriber_id')->primary();
            $table->string('account_no', 6)->nullable()->index();
            $table->string('serial_no', 50)->nullable()->index();
            $table->foreignUlid('nap_id')->nullable()->constrained('naps', 'nap_id')->restrictOnDelete();
            $table->unsignedInteger('nap_port')->nullable();
            $table->unsignedInteger('original_port')->nullable();
            $table->timestamp('port_freed_at')->nullable();
            $table->string('subscriber_name', 100);
            $table->string('subscriber_phone', 20)->nullable();
            $table->string('subscriber_email', 100)->nullable();
            $table->string('subscriber_address', 255)->nullable();
            $table->foreignUlid('package_id')->nullable()->constrained('packages', 'package_id')->restrictOnDelete();
            $table->date('activation_date')->nullable();
            $table->string('status', 20)->default('ACTIVE')->index();
            $table->string('coordinates', 100)->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->foreignUlid('user_id')->nullable()->constrained('users', 'id')->nullOnDelete();
            $table->unsignedInteger('green_tag')->nullable();
            $table->foreignUlid('modem_id')->nullable()->constrained('modems', 'id')->nullOnDelete();
            $table->date('subscription_start_date')->nullable();
            $table->string('billing_frequency', 20)->default('monthly');
            $table->date('next_billing_date')->nullable();
            $table->date('last_invoice_date')->nullable();
            $table->boolean('auto_invoice')->default(false);
            $table->decimal('outstanding_balance', 12, 2)->default(0);
            $table->decimal('credit_limit', 12, 2)->nullable();
            $table->string('payment_terms', 20)->default('prepaid');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['nap_id', 'nap_port']);
            $table->index(['nap_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('naps');
        Schema::dropIfExists('lcps');
        Schema::dropIfExists('olts');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('modems');
        Schema::dropIfExists('devices');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });

        Schema::dropIfExists('departments');
    }
};
