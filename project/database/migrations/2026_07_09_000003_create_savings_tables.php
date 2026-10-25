<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // GENERAL SAVINGS ACCOUNTS
        // ============================================================
        Schema::create('savings_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('scheme_id')->nullable();
            $table->string('account_number', 30)->unique();
            $table->decimal('balance', 15, 2)->default(0);
            $table->decimal('interest_rate', 8, 4)->default(0);
            $table->date('open_date');
            $table->enum('status', ['active', 'closed', 'frozen'])->default('active');
            $table->date('close_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('member_id');
            $table->index('branch_id');
        });

        // ============================================================
        // SAVINGS TRANSACTIONS (Deposit / Withdraw / Interest)
        // ============================================================
        Schema::create('savings_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('savings_account_id');
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id');
            $table->enum('type', ['deposit', 'withdrawal', 'interest', 'transfer_in', 'transfer_out'])->default('deposit');
            $table->decimal('amount', 15, 2);
            $table->decimal('balance_after', 15, 2)->default(0);
            $table->string('voucher_number', 30)->nullable();
            $table->date('transaction_date');
            $table->unsignedBigInteger('collected_by')->nullable()->comment('Field officer who collected');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('savings_account_id');
            $table->index('transaction_date');
        });

        // ============================================================
        // DPS ACCOUNTS
        // ============================================================
        Schema::create('dps_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('scheme_id');
            $table->string('account_number', 30)->unique();
            $table->decimal('installment_amount', 12, 2)->default(0);
            $table->enum('installment_frequency', ['daily', 'weekly', 'monthly'])->default('monthly');
            $table->integer('duration_months');
            $table->decimal('interest_rate', 8, 4)->default(0);
            $table->date('start_date');
            $table->date('maturity_date');
            $table->decimal('total_deposited', 15, 2)->default(0);
            $table->decimal('total_interest', 15, 2)->default(0);
            $table->decimal('maturity_amount', 15, 2)->default(0);
            $table->enum('status', ['active', 'matured', 'closed', 'defaulted'])->default('active');
            $table->date('close_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('member_id');
        });

        // ============================================================
        // DPS INSTALLMENTS
        // ============================================================
        Schema::create('dps_installments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dps_account_id');
            $table->unsignedBigInteger('member_id');
            $table->integer('installment_no');
            $table->date('due_date');
            $table->date('paid_date')->nullable();
            $table->decimal('amount', 12, 2)->default(0);
            $table->decimal('fine', 8, 2)->default(0);
            $table->enum('status', ['pending', 'paid', 'overdue'])->default('pending');
            $table->string('voucher_number', 30)->nullable();
            $table->unsignedBigInteger('collected_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->index('dps_account_id');
            $table->index('due_date');
        });

        // ============================================================
        // FDR ACCOUNTS (Fixed Deposit)
        // ============================================================
        Schema::create('fdr_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('scheme_id');
            $table->string('account_number', 30)->unique();
            $table->decimal('principal_amount', 15, 2);
            $table->decimal('interest_rate', 8, 4)->default(0);
            $table->integer('duration_months');
            $table->date('start_date');
            $table->date('maturity_date');
            $table->decimal('interest_earned', 15, 2)->default(0);
            $table->decimal('total_maturity', 15, 2)->default(0);
            $table->enum('status', ['active', 'matured', 'closed', 'renewed'])->default('active');
            $table->date('close_date')->nullable();
            $table->string('certificate_number', 30)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('member_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fdr_accounts');
        Schema::dropIfExists('dps_installments');
        Schema::dropIfExists('dps_accounts');
        Schema::dropIfExists('savings_transactions');
        Schema::dropIfExists('savings_accounts');
    }
};
