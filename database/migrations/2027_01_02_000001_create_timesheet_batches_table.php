<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('timesheet_batches')) {
            Schema::create('timesheet_batches', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
                $table->foreignId('client_contract_id')->constrained('client_contracts')->cascadeOnDelete();
                $table->string('batch_code', 64);
                $table->date('period_start');
                $table->date('period_end');
                $table->decimal('total_man_days', 10, 2)->default(0);
                $table->decimal('total_overtime_hours', 10, 2)->default(0);
                $table->decimal('gross_payout_amount', 14, 2)->default(0);
                $table->enum('status', ['draft', 'submitted', 'approved', 'locked', 'billed'])->default('draft');
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('locked_at')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique(['company_id', 'batch_code']);
                $table->index(['company_id', 'status', 'period_start'], 'ts_batches_tenant_status_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('timesheet_batches');
    }
};
