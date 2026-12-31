<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_letters', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnDelete();

            $table->foreignId('client_id')
                ->nullable()
                ->constrained('clients')
                ->nullOnDelete();

            $table->foreignId('salary_structure_id')
                ->nullable()
                ->constrained('employee_salary_structures')
                ->nullOnDelete();

            $table->string('letter_number')->unique();
            $table->date('letter_date');
            $table->date('joining_date')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();

            $table->string('designation')->nullable();
            $table->string('department')->nullable();
            $table->string('site_name')->nullable();

            $table->integer('probation_months')->default(0);
            $table->integer('notice_period_days')->default(30);

            $table->string('status')->default('Generated');

            $table->string('pdf_path')->nullable();
            $table->string('salary_reference_path')->nullable();
            $table->string('company_signature_path')->nullable();
            $table->string('candidate_signature_path')->nullable();

            $table->date('sent_at')->nullable();
            $table->date('joined_at')->nullable();

            $table->text('special_terms')->nullable();
            $table->text('remarks')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_letters');
    }
};
