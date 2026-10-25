<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // CHART OF ACCOUNTS
        // ============================================================
        Schema::create('account_heads', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->enum('type', ['asset', 'liability', 'income', 'expense', 'equity'])->index();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->integer('level')->default(1);
            $table->tinyInteger('is_system')->default(0)->comment('System accounts cannot be deleted');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->index('parent_id');
        });

        // ============================================================
        // BANK ACCOUNTS (NGO owns)
        // ============================================================
        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('bank_name');
            $table->string('branch_name')->nullable();
            $table->string('account_number', 50)->unique();
            $table->string('account_name');
            $table->enum('account_type', ['current', 'savings', 'stdr'])->default('current');
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->string('routing_number', 30)->nullable();
            $table->string('swift_code', 20)->nullable();
            $table->integer('checkbook_leaves')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        // ============================================================
        // VOUCHERS
        // ============================================================
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->enum('type', ['debit', 'credit', 'journal', 'contra'])->index();
            $table->string('voucher_number', 30)->unique();
            $table->date('voucher_date');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->text('narration')->nullable();
            $table->enum('status', ['draft', 'posted', 'cancelled'])->default('draft');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->index('voucher_date');
        });

        // ============================================================
        // VOUCHER ITEMS (double-entry bookkeeping)
        // ============================================================
        Schema::create('voucher_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('voucher_id');
            $table->unsignedBigInteger('account_head_id');
            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);
            $table->string('narration')->nullable();
            $table->timestamps();
            $table->index('voucher_id');
            $table->index('account_head_id');
        });

        // ============================================================
        // FUND TRANSFERS (inter-branch)
        // ============================================================
        Schema::create('fund_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('from_branch_id');
            $table->unsignedBigInteger('to_branch_id');
            $table->decimal('amount', 15, 2);
            $table->date('transfer_date');
            $table->string('reference_number', 30)->nullable();
            $table->text('purpose')->nullable();
            $table->enum('status', ['pending', 'approved', 'completed', 'cancelled'])->default('pending');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fund_transfers');
        Schema::dropIfExists('voucher_items');
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('bank_accounts');
        Schema::dropIfExists('account_heads');
    }
};
