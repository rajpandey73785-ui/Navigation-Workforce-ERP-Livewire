<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('company_id')
                ->constrained('companies')
                ->restrictOnDelete();

            $table->string('candidate_code', 50);

            // Personal information
            $table->string('full_name');
            $table->string('mobile', 20);
            $table->string('email')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 30)->nullable();

            // Address
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code', 20)->nullable();

            // Professional information
            $table->string('highest_qualification')->nullable();
            $table->decimal('experience_years', 5, 2)->nullable();
            $table->string('current_employer')->nullable();
            $table->text('skills')->nullable();

            // Job and deployment details
            $table->string('designation')->nullable();
            $table->string('department')->nullable();

            $table->foreignId('client_id')
                ->nullable()
                ->constrained('clients')
                ->nullOnDelete();

            $table->string('site_name')->nullable();
            $table->date('proposed_joining_date')->nullable();

            // Compensation expectations
            $table->decimal('current_salary', 12, 2)->nullable();
            $table->decimal('expected_salary', 12, 2)->nullable();
            $table->unsignedSmallInteger('notice_period_days')->nullable();

            // Candidate workflow
            $table->string('status', 40)->default('draft')->index();
            $table->boolean('consent_given')->default(false);
            $table->timestamp('consent_at')->nullable();
            $table->text('remarks')->nullable();

            // Employee conversion
            $table->foreignId('converted_employee_id')
                ->nullable()
                ->constrained('employees')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['company_id', 'candidate_code'],
                'company_candidate_code_unique'
            );

            $table->index(['company_id', 'status']);
            $table->index(['company_id', 'mobile']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
