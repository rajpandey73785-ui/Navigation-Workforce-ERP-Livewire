<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_salary_structures', function (Blueprint $table) {
            if (! Schema::hasColumn('employee_salary_structures', 'client_contract_id')) {
                $table->foreignId('client_contract_id')
                    ->nullable()
                    ->after('salary_template_id')
                    ->constrained('client_contracts')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('employee_salary_structures', 'effective_to')) {
                $table->date('effective_to')->nullable()->after('effective_from');
            }

            if (! Schema::hasColumn('employee_salary_structures', 'ctc_snapshot')) {
                $table->json('ctc_snapshot')->nullable();
            }

            if (! Schema::hasColumn('employee_salary_structures', 'locked_at')) {
                $table->timestamp('locked_at')->nullable();
            }
        });

        Schema::table('offer_letters', function (Blueprint $table) {
            if (! Schema::hasColumn('offer_letters', 'client_contract_id')) {
                $table->foreignId('client_contract_id')
                    ->nullable()
                    ->after('candidate_id')
                    ->constrained('client_contracts')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('offer_letters', 'approval_status')) {
                $table->enum('approval_status', ['draft', 'pending_approval', 'approved', 'rejected'])
                    ->default('draft');
            }

            if (! Schema::hasColumn('offer_letters', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            }

            if (! Schema::hasColumn('offer_letters', 'approved_at')) {
                $table->timestamp('approved_at')->nullable();
            }

            if (! Schema::hasColumn('offer_letters', 'response_token_hash')) {
                $table->string('response_token_hash', 64)->nullable()->unique();
            }

            if (! Schema::hasColumn('offer_letters', 'token_expires_at')) {
                $table->timestamp('token_expires_at')->nullable();
            }

            if (! Schema::hasColumn('offer_letters', 'sent_at')) {
                $table->timestamp('sent_at')->nullable();
            }

            if (! Schema::hasColumn('offer_letters', 'responded_at')) {
                $table->timestamp('responded_at')->nullable();
            }

            if (! Schema::hasColumn('offer_letters', 'ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }

            if (! Schema::hasColumn('offer_letters', 'decline_reason')) {
                $table->text('decline_reason')->nullable();
            }

            if (! Schema::hasColumn('offer_letters', 'terms_snapshot')) {
                $table->json('terms_snapshot')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('offer_letters', function (Blueprint $table) {
            foreach ([
                'terms_snapshot', 'decline_reason', 'ip_address', 'responded_at',
                'sent_at', 'token_expires_at', 'response_token_hash', 'approved_at',
                'approval_status',
            ] as $col) {
                if (Schema::hasColumn('offer_letters', $col)) {
                    $table->dropColumn($col);
                }
            }
            if (Schema::hasColumn('offer_letters', 'approved_by')) {
                $table->dropConstrainedForeignId('approved_by');
            }
            if (Schema::hasColumn('offer_letters', 'client_contract_id')) {
                $table->dropConstrainedForeignId('client_contract_id');
            }
        });

        Schema::table('employee_salary_structures', function (Blueprint $table) {
            foreach (['locked_at', 'ctc_snapshot', 'effective_to'] as $col) {
                if (Schema::hasColumn('employee_salary_structures', $col)) {
                    $table->dropColumn($col);
                }
            }
            if (Schema::hasColumn('employee_salary_structures', 'client_contract_id')) {
                $table->dropConstrainedForeignId('client_contract_id');
            }
        });
    }
};
