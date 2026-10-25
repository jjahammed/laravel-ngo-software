<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // CENTERS / AREAS (Field collection zones)
        // ============================================================
        Schema::create('centers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->text('address')->nullable();
            $table->unsignedBigInteger('field_officer_id')->nullable()->comment('Admin ID of the assigned field officer');
            $table->enum('collection_day', ['saturday', 'sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday'])->nullable();
            $table->time('collection_time')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
            $table->index('branch_id');
        });

        // ============================================================
        // COLLECTION SHEETS (daily headers)
        // ============================================================
        Schema::create('collection_sheets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('center_id');
            $table->unsignedBigInteger('branch_id');
            $table->date('collection_date');
            $table->decimal('total_savings', 15, 2)->default(0);
            $table->decimal('total_loan_repayment', 15, 2)->default(0);
            $table->decimal('total_dps', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->unsignedBigInteger('field_officer_id')->nullable();
            $table->enum('status', ['open', 'submitted', 'verified'])->default('open');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->index(['center_id', 'collection_date']);
        });

        // ============================================================
        // COLLECTION ENTRIES (per member per sheet)
        // ============================================================
        Schema::create('collection_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('collection_sheet_id');
            $table->unsignedBigInteger('member_id');
            $table->decimal('savings_amount', 12, 2)->default(0);
            $table->decimal('loan_repayment', 12, 2)->default(0);
            $table->decimal('dps_amount', 12, 2)->default(0);
            $table->decimal('penalty', 8, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('collection_sheet_id');
            $table->index('member_id');
        });

        // ============================================================
        // EMPLOYEES (HR)
        // ============================================================
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('admin_id')->nullable()->comment('Links to admins table if staff has system access');
            $table->string('employee_id', 20)->unique();
            $table->string('name');
            $table->enum('gender', ['male', 'female', 'other'])->default('male');
            $table->string('designation');
            $table->string('department')->nullable();
            $table->date('join_date');
            $table->string('phone', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('address')->nullable();
            $table->string('nid_number', 30)->nullable();
            $table->string('photo')->nullable();
            $table->decimal('basic_salary', 12, 2)->default(0);
            $table->decimal('house_rent', 10, 2)->default(0);
            $table->decimal('medical_allowance', 10, 2)->default(0);
            $table->decimal('transport_allowance', 10, 2)->default(0);
            $table->decimal('other_allowance', 10, 2)->default(0);
            $table->string('bank_account', 30)->nullable();
            $table->string('bank_name')->nullable();
            $table->enum('status', ['active', 'resigned', 'terminated'])->default('active');
            $table->date('resign_date')->nullable();
            $table->timestamps();
        });

        // ============================================================
        // ATTENDANCE
        // ============================================================
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->date('attendance_date');
            $table->enum('status', ['present', 'absent', 'half_day', 'holiday', 'leave'])->default('present');
            $table->time('check_in')->nullable();
            $table->time('check_out')->nullable();
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('marked_by')->nullable();
            $table->timestamps();
            $table->unique(['employee_id', 'attendance_date']);
        });

        // ============================================================
        // SALARY SHEETS
        // ============================================================
        Schema::create('salary_sheets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('month_year', 10)->comment('YYYY-MM format');
            $table->decimal('total_payable', 15, 2)->default(0);
            $table->decimal('total_paid', 15, 2)->default(0);
            $table->enum('status', ['draft', 'approved', 'paid'])->default('draft');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->unique(['branch_id', 'month_year']);
        });

        // ============================================================
        // SALARY SHEET ITEMS
        // ============================================================
        Schema::create('salary_sheet_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('salary_sheet_id');
            $table->unsignedBigInteger('employee_id');
            $table->integer('working_days')->default(0);
            $table->integer('present_days')->default(0);
            $table->decimal('basic', 12, 2)->default(0);
            $table->decimal('house_rent', 10, 2)->default(0);
            $table->decimal('medical', 10, 2)->default(0);
            $table->decimal('transport', 10, 2)->default(0);
            $table->decimal('other_allowance', 10, 2)->default(0);
            $table->decimal('gross_salary', 12, 2)->default(0);
            $table->decimal('loan_deduction', 10, 2)->default(0);
            $table->decimal('other_deduction', 10, 2)->default(0);
            $table->decimal('net_salary', 12, 2)->default(0);
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->date('paid_date')->nullable();
            $table->timestamps();
            $table->index('salary_sheet_id');
        });

        // ============================================================
        // LEAVE REQUESTS
        // ============================================================
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->enum('leave_type', ['casual', 'sick', 'annual', 'maternity', 'paternity', 'other'])->default('casual');
            $table->date('from_date');
            $table->date('to_date');
            $table->integer('total_days')->default(1);
            $table->text('reason')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('employee_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('salary_sheet_items');
        Schema::dropIfExists('salary_sheets');
        Schema::dropIfExists('attendance');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('collection_entries');
        Schema::dropIfExists('collection_sheets');
        Schema::dropIfExists('centers');
    }
};
