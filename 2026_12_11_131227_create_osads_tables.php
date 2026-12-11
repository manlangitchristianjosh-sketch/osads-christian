<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('acronym')->nullable();
            $table->timestamps();
        });

        // Figure 3: Annual Accreditation
        Schema::create('accreditations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('academic_year');
            $table->string('constitution_path')->nullable();
            $table->string('officers_path')->nullable();
            $table->string('action_plan_path')->nullable();
            $table->enum('status', ['Pending', 'For Revision', 'Approved'])->default('Pending');
            $table->timestamps();
        });

        // Figure 4: Event Proposals
        Schema::create('event_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->date('proposed_date');
            $table->string('venue');
            $table->text('objectives');
            $table->string('document_path')->nullable();
            $table->enum('status', ['Pending', 'For Revision', 'Approved'])->default('Pending');
            $table->timestamps();
        });

        // Figure 5: Financial Statement & Liquidation
        Schema::create('financial_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('activity_name');
            $table->decimal('funds_received', 12, 2);
            $table->decimal('expenses', 12, 2);
            $table->decimal('remaining_balance', 12, 2);
            $table->string('receipt_path')->nullable();
            $table->enum('status', ['Pending', 'For Revision', 'Approved'])->default('Pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_reports');
        Schema::dropIfExists('event_proposals');
        Schema::dropIfExists('accreditations');
        Schema::dropIfExists('organizations');
    }
};
