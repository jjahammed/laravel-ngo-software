<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (!Schema::hasColumn('generalsettings', 'contact_address')) {
                $table->text('contact_address')->nullable()->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->after('email');
            }
            if (!Schema::hasColumn('generalsettings', 'contact_phone')) {
                $table->string('contact_phone', 50)->nullable()->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->after('contact_address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (Schema::hasColumn('generalsettings', 'contact_phone')) {
                $table->dropColumn('contact_phone');
            }
            if (Schema::hasColumn('generalsettings', 'contact_address')) {
                $table->dropColumn('contact_address');
            }
        });
    }
};
