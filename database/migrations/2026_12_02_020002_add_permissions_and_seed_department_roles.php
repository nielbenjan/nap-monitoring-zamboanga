<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /** @var array<string, array{string, string, list<string>}> */
    private array $departments = [
        'PLANNING' => ['Planning', 'Planning department', ['olts', 'lcps', 'naps']],
        'TE' => ['Transmission and Enterprise', 'Transmission and Enterprise department', ['lcps', 'naps']],
        'TAC' => ['Technical Assistance Center', 'Technical Assistance Center department', ['naps', 'subscribers']],
        'NOC' => ['Network Operations Center', 'Network Operations Center department', ['olts', 'lcps', 'naps', 'subscribers']],
        'CSR' => ['Customer Service Representatives', 'Customer Service Representatives department', ['naps', 'subscribers']],
        'PCC' => ['Parasat Customer Care', 'Parasat Customer Care department', ['subscribers']],
        'NOD' => ['Network Operations Department', 'Network Operations Department', ['subscribers']],
    ];

    public function up(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            $table->json('permissions')->nullable()->after('description');
        });

        $now = now();
        DB::table('roles')->where('role_key', 'ADMIN')->update([
            'name' => 'Admin',
            'description' => 'Full access, including user and role administration.',
            'permissions' => json_encode(['olts', 'lcps', 'naps', 'subscribers']),
            'is_active' => true,
            'updated_at' => $now,
        ]);

        foreach (['MANAGER', 'OPERATOR', 'VIEWER'] as $legacyRole) {
            DB::table('roles')->where('role_key', $legacyRole)->update([
                'is_active' => false,
                'permissions' => json_encode([]),
                'updated_at' => $now,
            ]);
        }

        foreach ($this->departments as $code => [$name, $description, $permissions]) {
            DB::table('roles')->updateOrInsert(['role_key' => $code], [
                'name' => $name,
                'description' => $description,
                'permissions' => json_encode($permissions),
                'is_system' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $department = DB::table('departments')->where('code', $code)->first();
            if ($department) {
                DB::table('departments')->where('code', $code)->update([
                    'name' => $name,
                    'description' => $description,
                    'status' => 'ACTIVE',
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('departments')->insert([
                    'department_id' => (string) Str::ulid(),
                    'name' => $name,
                    'code' => $code,
                    'description' => $description,
                    'status' => 'ACTIVE',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('roles', function (Blueprint $table): void {
            $table->dropColumn('permissions');
        });
    }
};
