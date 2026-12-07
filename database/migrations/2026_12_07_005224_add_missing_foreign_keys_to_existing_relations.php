<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const RELATIONS = [
        ['users', 'department_id', 'departments', 'department_id', 'repair_users_department_id_foreign'],
        ['packages', 'user_id', 'users', 'id', 'repair_packages_user_id_foreign'],
        ['packages', 'updated_by', 'users', 'id', 'repair_packages_updated_by_foreign'],
        ['olts', 'user_id', 'users', 'id', 'repair_olts_user_id_foreign'],
        ['olts', 'updated_by', 'users', 'id', 'repair_olts_updated_by_foreign'],
        ['lcps', 'user_id', 'users', 'id', 'repair_lcps_user_id_foreign'],
        ['lcps', 'updated_by', 'users', 'id', 'repair_lcps_updated_by_foreign'],
        ['naps', 'user_id', 'users', 'id', 'repair_naps_user_id_foreign'],
        ['naps', 'updated_by', 'users', 'id', 'repair_naps_updated_by_foreign'],
        ['subscribers', 'user_id', 'users', 'id', 'repair_subscribers_user_id_foreign'],
        ['invoices', 'user_id', 'users', 'id', 'repair_invoices_user_id_foreign'],
        ['invoices', 'updated_by', 'users', 'id', 'repair_invoices_updated_by_foreign'],
        ['payments', 'user_id', 'users', 'id', 'repair_payments_user_id_foreign'],
        ['payments', 'updated_by', 'users', 'id', 'repair_payments_updated_by_foreign'],
        ['subscriber_audit_logs', 'subscriber_id', 'subscribers', 'subscriber_id', 'repair_sub_audit_subscriber_foreign'],
        ['subscriber_audit_logs', 'user_id', 'users', 'id', 'repair_sub_audit_user_foreign'],
    ];

    public function up(): void
    {
        foreach (self::RELATIONS as [$table, $column, $parent, $parentColumn, $name]) {
            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)
                || ! Schema::hasTable($parent) || ! Schema::hasColumn($parent, $parentColumn)) {
                continue;
            }

            $exists = collect(Schema::getForeignKeys($table))->contains(
                fn (array $foreignKey): bool => $foreignKey['columns'] === [$column]
                    && $foreignKey['foreign_table'] === $parent
                    && $foreignKey['foreign_columns'] === [$parentColumn]
            );

            if (! $exists) {
                Schema::table($table, function (Blueprint $blueprint) use ($column, $parent, $parentColumn, $name): void {
                    $blueprint->foreign($column, $name)
                        ->references($parentColumn)
                        ->on($parent)
                        ->nullOnDelete();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (self::RELATIONS as [$table, , , , $name]) {
            if (Schema::hasTable($table)) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropForeign($name));
            }
        }
    }
};
