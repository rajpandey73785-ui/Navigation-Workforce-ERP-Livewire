<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->constrained()->cascadeOnDelete();

            $table->string('contract_code', 64);
            $table->string('title')->nullable();
            $table->string('state_code', 4)->nullable();
            $table->string('gstin', 15)->nullable();
            $table->string('po_number', 64)->nullable();

            $table->decimal('po_value', 14, 2)->default(0);
            $table->decimal('consumed_value', 14, 2)->default(0);
            $table->unsignedInteger('headcount_cap')->nullable();

            $table->enum('billing_cycle', ['monthly', 'biweekly', 'weekly'])->default('monthly');
            $table->enum('markup_type', ['percent', 'fixed'])->default('percent');
            $table->decimal('markup_value', 10, 2)->default(0);
            $table->decimal('gst_rate', 5, 2)->default(18.00);
            $table->unsignedSmallInteger('payment_terms_days')->default(30);

            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->enum('status', ['draft', 'pending_approval', 'active', 'expired', 'suspended'])->default('draft');
            $table->json('compliance_rules')->nullable(); // PF/ESIC/PT/LWF overrides

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'contract_code']);
            $table->index(['company_id', 'client_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_contracts');
    }
};
