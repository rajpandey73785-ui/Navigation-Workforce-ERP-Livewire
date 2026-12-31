<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('client_invoices')) {
            Schema::create('client_invoices', function (Blueprint $table) {
                $table->id();
                $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
                $table->foreignId('client_contract_id')->constrained('client_contracts')->cascadeOnDelete();
                $table->foreignId('timesheet_batch_id')->nullable()->constrained('timesheet_batches')->nullOnDelete();
                $table->string('invoice_number', 64);
                $table->date('invoice_date');
                $table->date('due_date');
                $table->string('place_of_supply_state', 4)->nullable();
                $table->boolean('is_igst')->default(false);
                $table->decimal('base_amount', 14, 2)->default(0);
                $table->decimal('markup_amount', 14, 2)->default(0);
                $table->decimal('taxable_amount', 14, 2)->default(0);
                $table->decimal('cgst_amount', 14, 2)->default(0);
                $table->decimal('sgst_amount', 14, 2)->default(0);
                $table->decimal('igst_amount', 14, 2)->default(0);
                $table->decimal('total_amount', 14, 2)->default(0);
                $table->decimal('paid_amount', 14, 2)->default(0);
                $table->enum('status', ['draft', 'issued', 'partially_paid', 'paid', 'void'])->default('draft');
                $table->timestamp('issued_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->unique(['company_id', 'invoice_number']);
                $table->index(['company_id', 'status', 'due_date'], 'client_inv_tenant_status_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('client_invoices');
    }
};
