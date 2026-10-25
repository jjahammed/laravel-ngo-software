<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // EMPLOYEE LOCATION TRACKING
        // ============================================================
        Schema::create('employee_location_trackings', function (Blueprint $table) {
            $table->id();
            $table->string('location_code', 30)->unique();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->date('tracking_date');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('gps_accuracy', 8, 2)->nullable();
            $table->text('location_address')->nullable();
            $table->decimal('travel_distance', 10, 2)->default(0);
            $table->integer('travel_duration')->default(0)->comment('minutes');
            $table->string('device_name')->nullable();
            $table->string('imei_number', 30)->nullable();
            $table->enum('internet_status', ['online', 'offline'])->default('online');
            $table->string('check_in_selfie')->nullable();
            $table->string('check_out_selfie')->nullable();
            $table->enum('location_verification_status', ['verified', 'unverified'])->default('unverified');
            $table->enum('live_tracking_status', ['active', 'inactive'])->default('inactive');
            $table->tinyInteger('battery_percentage')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index(['employee_id', 'tracking_date']);
        });

        // ============================================================
        // ENHANCE ATTENDANCE
        // ============================================================
        if (Schema::hasTable('attendance')) {
            Schema::table('attendance', function (Blueprint $table) {
                if (!Schema::hasColumn('attendance', 'attendance_code')) {
                    $table->string('attendance_code', 30)->nullable()->after('id');
                }
                if (!Schema::hasColumn('attendance', 'attendance_type')) {
                    $table->enum('attendance_type', ['office', 'field_duty', 'remote'])->default('office')->after('attendance_date');
                }
                if (!Schema::hasColumn('attendance', 'late_minutes')) {
                    $table->integer('late_minutes')->default(0)->after('check_out');
                }
                if (!Schema::hasColumn('attendance', 'working_hours')) {
                    $table->decimal('working_hours', 5, 2)->default(0)->after('late_minutes');
                }
                if (!Schema::hasColumn('attendance', 'leave_type')) {
                    $table->enum('leave_type', ['casual', 'sick', 'annual', 'maternity', 'without_pay'])->nullable()->after('working_hours');
                }
                if (!Schema::hasColumn('attendance', 'approved_leave_by')) {
                    $table->unsignedBigInteger('approved_leave_by')->nullable()->after('leave_type');
                }
                if (!Schema::hasColumn('attendance', 'location_verified')) {
                    $table->enum('location_verified', ['yes', 'no'])->default('no')->after('approved_leave_by');
                }
                if (!Schema::hasColumn('attendance', 'biometric_verification')) {
                    $table->boolean('biometric_verification')->default(false)->after('location_verified');
                }
                if (!Schema::hasColumn('attendance', 'fingerprint_verification')) {
                    $table->boolean('fingerprint_verification')->default(false)->after('biometric_verification');
                }
                if (!Schema::hasColumn('attendance', 'face_verification')) {
                    $table->boolean('face_verification')->default(false)->after('fingerprint_verification');
                }
                if (!Schema::hasColumn('attendance', 'gps_verification')) {
                    $table->boolean('gps_verification')->default(false)->after('face_verification');
                }
                if (!Schema::hasColumn('attendance', 'ip_address')) {
                    $table->string('ip_address', 45)->nullable()->after('gps_verification');
                }
                if (!Schema::hasColumn('attendance', 'device_name')) {
                    $table->string('device_name')->nullable()->after('ip_address');
                }
                if (!Schema::hasColumn('attendance', 'selfie')) {
                    $table->string('selfie')->nullable()->after('device_name');
                }
            });
        }

        // ============================================================
        // ENHANCE LEAVE REQUESTS
        // ============================================================
        if (Schema::hasTable('leave_requests')) {
            Schema::table('leave_requests', function (Blueprint $table) {
                if (!Schema::hasColumn('leave_requests', 'application_number')) {
                    $table->string('application_number', 30)->nullable()->unique()->after('id');
                }
                if (!Schema::hasColumn('leave_requests', 'applied_date')) {
                    $table->date('applied_date')->nullable()->after('total_days');
                }
                if (!Schema::hasColumn('leave_requests', 'approval_date')) {
                    $table->date('approval_date')->nullable()->after('approved_at');
                }
            });
        }

        // ============================================================
        // SUPPORT TICKETS / COMPLAINTS
        // ============================================================
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            $table->string('individual_number', 20)->nullable();
            $table->unsignedBigInteger('member_id')->nullable();
            $table->string('customer_name');
            $table->string('mobile_number', 20);
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('complaint_category')->nullable();
            $table->string('complaint_type')->nullable();
            $table->string('subject');
            $table->text('description')->nullable();
            $table->enum('priority', ['low', 'medium', 'high', 'emergency'])->default('medium');
            $table->date('complaint_date');
            $table->unsignedBigInteger('assigned_officer_id')->nullable();
            $table->date('expected_resolution_date')->nullable();
            $table->date('actual_resolution_date')->nullable();
            $table->text('resolution_details')->nullable();
            $table->string('supporting_document')->nullable();
            $table->text('customer_feedback')->nullable();
            $table->tinyInteger('customer_rating')->nullable();
            $table->enum('ticket_status', ['open', 'pending', 'under_investigation', 'in_progress', 'resolved', 'closed', 'rejected'])->default('open');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('branch_id');
            $table->index('ticket_status');
        });

        // ============================================================
        // EMAIL NOTIFICATION LOGS
        // ============================================================
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->string('message_number', 30)->nullable();
            $table->unsignedBigInteger('member_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('email_address');
            $table->string('subject');
            $table->text('email_content');
            $table->timestamp('sent_date')->nullable();
            $table->enum('delivery_status', ['sent', 'failed', 'pending', 'delivered'])->default('pending');
            $table->unsignedBigInteger('sent_by')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // ============================================================
        // ENHANCE SMS LOGS
        // ============================================================
        if (Schema::hasTable('sms_logs')) {
            Schema::table('sms_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('sms_logs', 'message_number')) {
                    $table->string('message_number', 30)->nullable()->after('id');
                }
                if (!Schema::hasColumn('sms_logs', 'customer_name')) {
                    $table->string('customer_name')->nullable()->after('member_id');
                }
                if (!Schema::hasColumn('sms_logs', 'gateway_response')) {
                    $table->text('gateway_response')->nullable()->after('provider_response');
                }
                if (!Schema::hasColumn('sms_logs', 'remarks')) {
                    $table->text('remarks')->nullable();
                }
            });
        }

        // ============================================================
        // INTERNAL NOTICES
        // ============================================================
        Schema::create('internal_notices', function (Blueprint $table) {
            $table->id();
            $table->string('notice_number', 30)->unique();
            $table->string('individual_number', 6)->nullable();
            $table->string('title');
            $table->enum('notice_type', ['general', 'holiday', 'meeting', 'training', 'emergency', 'policy', 'circular', 'department_notice'])->default('general');
            $table->boolean('branch_notice')->default(false);
            $table->text('description')->nullable();
            $table->date('notice_date');
            $table->date('effective_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->unsignedBigInteger('applicable_branch_id')->nullable();
            $table->string('applicable_department')->nullable();
            $table->text('applicable_employees')->nullable()->comment('JSON employee IDs');
            $table->string('attachment')->nullable();
            $table->unsignedBigInteger('published_by')->nullable();
            $table->unsignedBigInteger('approval_by')->nullable();
            $table->enum('notice_status', ['draft', 'published', 'expired', 'cancelled'])->default('draft');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        // ============================================================
        // EMPLOYEE TASKS
        // ============================================================
        Schema::create('employee_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task_number', 30)->unique();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('task_priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->date('task_start_date')->nullable();
            $table->date('task_end_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->enum('task_status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('employee_id');
        });

        // ============================================================
        // CASH CLOSE
        // ============================================================
        Schema::create('cash_closes', function (Blueprint $table) {
            $table->id();
            $table->string('cash_close_number', 30)->unique();
            $table->unsignedBigInteger('branch_id');
            $table->date('closing_date');
            $table->decimal('opening_cash_balance', 15, 2)->default(0);
            $table->decimal('total_cash_received', 15, 2)->default(0);
            $table->decimal('total_cash_payment', 15, 2)->default(0);
            $table->decimal('total_cash_collection', 15, 2)->default(0);
            $table->decimal('total_cash_deposit', 15, 2)->default(0);
            $table->decimal('total_cash_withdrawal', 15, 2)->default(0);
            $table->decimal('total_expenses', 15, 2)->default(0);
            $table->decimal('total_income', 15, 2)->default(0);
            $table->decimal('expected_closing_balance', 15, 2)->default(0);
            $table->decimal('physical_cash_count', 15, 2)->default(0);
            $table->decimal('cash_difference', 15, 2)->default(0);
            $table->text('difference_reason')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->time('closing_time')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['branch_id', 'closing_date']);
        });

        // ============================================================
        // STATEMENT REQUESTS
        // ============================================================
        Schema::create('statement_requests', function (Blueprint $table) {
            $table->id();
            $table->string('statement_number', 30)->unique();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->enum('statement_type', ['savings', 'loan', 'dps', 'fdr', 'share'])->default('savings');
            $table->date('from_date')->nullable();
            $table->date('to_date')->nullable();
            $table->decimal('cost', 10, 2)->default(0);
            $table->enum('status', ['request', 'received', 'approved', 'rejected', 'cancelled', 'complete'])->default('request');
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('processed_by')->nullable();
            $table->timestamps();
            $table->index('member_id');
        });

        // ============================================================
        // LOGIN HISTORY
        // ============================================================
        Schema::create('login_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->string('user_name')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('device_name')->nullable();
            $table->string('browser')->nullable();
            $table->enum('status', ['success', 'failed', 'logout'])->default('success');
            $table->timestamp('login_at')->nullable();
            $table->timestamp('logout_at')->nullable();
            $table->timestamps();
            $table->index('admin_id');
            $table->index('login_at');
        });

        // ============================================================
        // MEMBER DOCUMENTS
        // ============================================================
        Schema::create('member_documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_number', 30)->unique();
            $table->unsignedBigInteger('member_id');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->string('document_type');
            $table->string('file_path')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected', 'archived', 'returned', 'transferred'])->default('pending');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->date('verified_date')->nullable();
            $table->string('courier_ref')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->index('member_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_documents');
        Schema::dropIfExists('login_histories');
        Schema::dropIfExists('statement_requests');
        Schema::dropIfExists('cash_closes');
        Schema::dropIfExists('employee_tasks');
        Schema::dropIfExists('internal_notices');
        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('employee_location_trackings');
    }
};
