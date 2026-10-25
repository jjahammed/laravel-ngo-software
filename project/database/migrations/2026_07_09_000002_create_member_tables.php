<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // MEMBERS
        // ============================================================
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->string('account_number', 30)->unique();
            $table->string('name');
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('spouse_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->default('male');
            $table->string('nid_number', 30)->nullable();
            $table->string('nid_photo_front')->nullable();
            $table->string('nid_photo_back')->nullable();
            $table->string('photo')->nullable();
            $table->text('address')->nullable();
            $table->string('village')->nullable();
            $table->string('union_name')->nullable();
            $table->string('upazila')->nullable();
            $table->string('district')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('phone2', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->enum('occupation', ['farmer', 'business', 'service', 'housewife', 'other'])->default('other');
            $table->decimal('monthly_income', 12, 2)->default(0);
            $table->date('join_date');
            $table->enum('kyc_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->unsignedBigInteger('kyc_verified_by')->nullable();
            $table->timestamp('kyc_verified_at')->nullable();
            $table->integer('total_shares')->default(0);
            $table->decimal('share_amount', 12, 2)->default(0);
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('branch_id');
            $table->index('account_number');
        });

        // ============================================================
        // NOMINEES
        // ============================================================
        Schema::create('nominees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->string('name');
            $table->string('relation');
            $table->date('date_of_birth')->nullable();
            $table->string('nid_number', 30)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->decimal('share_percent', 5, 2)->default(100);
            $table->timestamps();
            $table->index('member_id');
        });

        // ============================================================
        // SHARE TRANSACTIONS
        // ============================================================
        Schema::create('share_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id');
            $table->enum('type', ['buy', 'sell', 'dividend'])->default('buy');
            $table->integer('shares')->default(0);
            $table->decimal('amount_per_share', 10, 4)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('voucher_number', 30)->nullable();
            $table->date('transaction_date');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('member_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('share_transactions');
        Schema::dropIfExists('nominees');
        Schema::dropIfExists('members');
    }
};
