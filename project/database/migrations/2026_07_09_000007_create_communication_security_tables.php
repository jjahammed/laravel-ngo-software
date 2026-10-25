<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ============================================================
        // SMS LOGS
        // ============================================================
        Schema::create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_id')->nullable();
            $table->string('phone', 20);
            $table->text('message');
            $table->enum('type', ['deposit', 'withdrawal', 'loan_disbursement', 'installment_reminder', 'installment_paid', 'general', 'otp'])->default('general');
            $table->enum('status', ['sent', 'failed', 'pending'])->default('pending');
            $table->string('provider_response')->nullable();
            $table->unsignedBigInteger('sent_by')->nullable();
            $table->timestamps();
            $table->index('member_id');
            $table->index('created_at');
        });

        // ============================================================
        // SYSTEM NOTIFICATIONS
        // ============================================================
        Schema::create('system_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('admin_id')->nullable()->comment('NULL = broadcast to all');
            $table->string('title');
            $table->text('message');
            $table->enum('type', ['info', 'warning', 'success', 'danger'])->default('info');
            $table->string('icon', 50)->nullable();
            $table->tinyInteger('is_read')->default(0);
            $table->string('action_url')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index('admin_id');
        });

        // ============================================================
        // DATABASE BACKUPS LOG
        // ============================================================
        Schema::create('database_backups', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size')->default(0)->comment('bytes');
            $table->enum('type', ['manual', 'auto'])->default('manual');
            $table->enum('status', ['success', 'failed'])->default('success');
            $table->string('error_message')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('database_backups');
        Schema::dropIfExists('system_notifications');
        Schema::dropIfExists('sms_logs');
    }
};
