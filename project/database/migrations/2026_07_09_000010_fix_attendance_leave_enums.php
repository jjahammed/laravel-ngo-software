<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('attendance')) {
            DB::statement("ALTER TABLE attendance MODIFY status ENUM('present','absent','late','half_day','holiday','leave','weekend') NOT NULL DEFAULT 'present'");
        }
        if (Schema::hasTable('leave_requests')) {
            DB::statement("ALTER TABLE leave_requests MODIFY leave_type ENUM('casual','sick','annual','maternity','paternity','without_pay','other') NOT NULL DEFAULT 'casual'");
            DB::statement("ALTER TABLE leave_requests MODIFY status ENUM('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('attendance')) {
            DB::statement("ALTER TABLE attendance MODIFY status ENUM('present','absent','half_day','holiday','leave') NOT NULL DEFAULT 'present'");
        }
        if (Schema::hasTable('leave_requests')) {
            DB::statement("ALTER TABLE leave_requests MODIFY leave_type ENUM('casual','sick','annual','maternity','paternity','other') NOT NULL DEFAULT 'casual'");
            DB::statement("ALTER TABLE leave_requests MODIFY status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");
        }
    }
};
