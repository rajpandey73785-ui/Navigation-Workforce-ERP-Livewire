<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'users',
            'employees',
            'clients',
            'attendances',
            'payrolls',
            'salary_templates',
            'employee_salary_structures',
            'offer_letters',
            'user_permissions',
            'permission_audits',
        ];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            if (Schema::hasColumn($tableName, 'company_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('company_id')
                    ->nullable()
                    ->constrained('companies')
                    ->restrictOnDelete();

                $table->index('company_id');
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'users',
            'employees',
            'clients',
            'attendances',
            'payrolls',
            'salary_templates',
            'employee_salary_structures',
            'offer_letters',
            'user_permissions',
            'permission_audits',
        ];

        foreach (array_reverse($tables) as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            if (! Schema::hasColumn($tableName, 'company_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('company_id');
            });
        }
    }
};
