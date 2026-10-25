<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // LOAN APPLICATIONS
        // ============================================================
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('scheme_id');
            $table->string('application_number', 30)->unique();
            $table->decimal('requested_amount', 15, 2);
            $table->integer('duration_months');
            $table->enum('purpose', ['agriculture', 'business', 'education', 'housing', 'emergency', 'other'])->default('other');
            $table->text('purpose_details')->nullable();
            $table->string('collateral')->nullable();
            $table->text('collateral_details')->nullable();
            $table->enum('status', ['pending', 'verified', 'approved', 'rejected', 'disbursed', 'cancelled'])->default('pending');
            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->text('remarks')->nullable();
            $table->date('application_date');
            $table->timestamps();
            $table->index('member_id');
            $table->index('status');
        });

        // ============================================================
        // LOAN GUARANTORS
        // ============================================================
        Schema::create('loan_guarantors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_application_id');
            $table->unsignedBigInteger('guarantor_member_id')->nullable()->comment('If guarantor is also a member');
            $table->string('name');
            $table->string('nid_number', 30)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('relation');
            $table->string('photo')->nullable();
            $table->string('nid_photo_front')->nullable();
            $table->timestamps();
            $table->index('loan_application_id');
        });

        // ============================================================
        // LOANS (Approved & Disbursed)
        // ============================================================
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_application_id');
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('scheme_id');
            $table->string('loan_number', 30)->unique();
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('interest_rate', 8, 4);
            $table->enum('interest_method', ['flat', 'declining'])->default('flat');
            $table->integer('duration_months');
            $table->decimal('processing_fee', 12, 2)->default(0);
            $table->decimal('total_payable', 15, 2)->default(0);
            $table->decimal('total_paid', 15, 2)->default(0);
            $table->decimal('outstanding', 15, 2)->default(0);
            $table->decimal('total_interest_paid', 15, 2)->default(0);
            $table->decimal('total_penalty_paid', 15, 2)->default(0);
            $table->date('disbursement_date');
            $table->date('first_installment_date');
            $table->date('last_installment_date')->nullable();
            $table->enum('disbursement_method', ['cash', 'bank', 'mobile_banking'])->default('cash');
            $table->string('bank_account_no')->nullable();
            $table->enum('status', ['active', 'closed', 'defaulted', 'written_off'])->default('active');
            $table->unsignedBigInteger('disbursed_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('member_id');
            $table->index('status');
        });

        // ============================================================
        // LOAN SCHEDULES (EMI schedule)
        // ============================================================
        Schema::create('loan_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->integer('installment_no');
            $table->date('due_date');
            $table->decimal('principal', 12, 2)->default(0);
            $table->decimal('interest', 12, 2)->default(0);
            $table->decimal('total_due', 12, 2)->default(0);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->decimal('balance', 12, 2)->default(0);
            $table->enum('status', ['pending', 'partial', 'paid', 'overdue'])->default('pending');
            $table->timestamps();
            $table->index('loan_id');
            $table->index('due_date');
        });

        // ============================================================
        // LOAN REPAYMENTS
        // ============================================================
        Schema::create('loan_repayments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->unsignedBigInteger('loan_schedule_id')->nullable();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id');
            $table->decimal('principal_paid', 12, 2)->default(0);
            $table->decimal('interest_paid', 12, 2)->default(0);
            $table->decimal('penalty_paid', 8, 2)->default(0);
            $table->decimal('total_paid', 12, 2)->default(0);
            $table->decimal('outstanding_after', 12, 2)->default(0);
            $table->date('payment_date');
            $table->string('voucher_number', 30)->nullable();
            $table->enum('payment_method', ['cash', 'bank', 'mobile_banking'])->default('cash');
            $table->unsignedBigInteger('collected_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('loan_id');
            $table->index('payment_date');
        });

        // ============================================================
        // LOAN PENALTIES (auto-generated late fees)
        // ============================================================
        Schema::create('loan_penalties', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->unsignedBigInteger('loan_schedule_id');
            $table->unsignedBigInteger('member_id');
            $table->integer('days_overdue');
            $table->decimal('penalty_amount', 12, 2);
            $table->enum('status', ['pending', 'paid', 'waived'])->default('pending');
            $table->date('generated_date');
            $table->date('paid_date')->nullable();
            $table->timestamps();
            $table->index('loan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_penalties');
        Schema::dropIfExists('loan_repayments');
        Schema::dropIfExists('loan_schedules');
        Schema::dropIfExists('loans');
        Schema::dropIfExists('loan_guarantors');
        Schema::dropIfExists('loan_applications');
    }
};
