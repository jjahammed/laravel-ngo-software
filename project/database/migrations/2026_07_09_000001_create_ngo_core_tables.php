<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // BRANCHES
        // ============================================================
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('manager_name')->nullable();
            $table->decimal('max_loan_limit', 15, 2)->default(0);
            $table->decimal('max_savings_limit', 15, 2)->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        // ============================================================
        // NGO SETTINGS (financial-year, currency, etc.)
        // ============================================================
        Schema::create('ngo_settings', function (Blueprint $table) {
            $table->id();
            $table->string('org_name')->nullable();
            $table->string('org_short_name', 50)->nullable();
            $table->string('currency_symbol', 10)->default('৳');
            $table->string('currency_code', 10)->default('BDT');
            $table->string('timezone', 50)->default('Asia/Dhaka');
            $table->string('financial_year_start', 10)->default('01-01');
            $table->string('financial_year_end', 10)->default('12-31');
            $table->string('reg_number')->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('logo')->nullable();
            $table->string('sms_api_key')->nullable();
            $table->string('sms_api_url')->nullable();
            $table->string('sms_sender_id', 50)->nullable();
            $table->tinyInteger('sms_enabled')->default(0);
            $table->integer('auto_logout_minutes')->default(30);
            $table->timestamps();
        });

        // ============================================================
        // SCHEMES  (Loan products / DPS plans / Savings rates)
        // ============================================================
        Schema::create('schemes', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['loan', 'dps', 'fdr', 'savings'])->index();
            $table->string('name');
            $table->string('code', 30)->unique();
            $table->decimal('interest_rate', 8, 4)->default(0);
            $table->enum('interest_method', ['flat', 'declining'])->default('flat')->comment('For loans');
            $table->integer('duration_months')->nullable()->comment('For DPS / FDR / Loan');
            $table->decimal('min_amount', 15, 2)->default(0);
            $table->decimal('max_amount', 15, 2)->default(0);
            $table->decimal('processing_fee_percent', 8, 4)->default(0);
            $table->decimal('late_fee_percent', 8, 4)->default(0);
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });

        // ============================================================
        // PERMISSIONS & ROLE-PERMISSIONS (RBAC)
        // ============================================================
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('label');
            $table->string('group')->nullable();
            $table->timestamps();
        });

        Schema::create('role_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('permission_id');
            $table->primary(['role_id', 'permission_id']);
        });

        // ============================================================
        // AUDIT LOGS
        // ============================================================
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->string('action', 100);
            $table->string('module', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('old_values')->nullable();
            $table->text('new_values')->nullable();
            $table->timestamps();
            $table->index('admin_id');
            $table->index('created_at');
        });

        // ============================================================
        // Add branch_id to admins
        // ============================================================
        if (!Schema::hasColumn('admins', 'branch_id')) {
            Schema::table('admins', function (Blueprint $table) {
                $table->unsignedBigInteger('branch_id')->nullable()->after('role_id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            if (Schema::hasColumn('admins', 'branch_id')) {
                $table->dropColumn('branch_id');
            }
        });
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('role_permissions');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('schemes');
        Schema::dropIfExists('ngo_settings');
        Schema::dropIfExists('branches');
    }
};
