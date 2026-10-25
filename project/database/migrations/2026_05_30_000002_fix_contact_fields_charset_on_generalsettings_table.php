<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('generalsettings', 'contact_address')) {
            return;
        }

        DB::statement('ALTER TABLE `generalsettings` MODIFY `contact_address` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL');
        DB::statement('ALTER TABLE `generalsettings` MODIFY `contact_phone` VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL');
    }

    public function down(): void
    {
        if (!Schema::hasColumn('generalsettings', 'contact_address')) {
            return;
        }

        DB::statement('ALTER TABLE `generalsettings` MODIFY `contact_address` TEXT CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL');
        DB::statement('ALTER TABLE `generalsettings` MODIFY `contact_phone` VARCHAR(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NULL');
    }
};
