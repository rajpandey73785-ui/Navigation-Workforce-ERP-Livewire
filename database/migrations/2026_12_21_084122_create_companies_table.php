<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            // Company identity
            $table->string('company_name');
            $table->string('legal_name')->nullable();
            $table->string('slug')->unique();

            // Contact and registration
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('gstin', 20)->nullable();
            $table->string('pan', 20)->nullable();

            // Registered address
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('country')->default('India');

            // Company branding
            $table->string('logo_path')->nullable();
            $table->string('letterhead_path')->nullable();
            $table->string('brand_color', 20)->nullable();

            // Authorized signatory
            $table->string('signatory_name')->nullable();
            $table->string('signatory_designation')->nullable();
            $table->string('signatory_signature_path')->nullable();

            // Registration approval
            $table->string('status')->default('pending')->index();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();

            // Company-specific configurable settings
            $table->json('settings')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
