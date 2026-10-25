<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (!Schema::hasColumn('generalsettings', 'prothom_alo_fetch_interval')) {
                $table->unsignedSmallInteger('prothom_alo_fetch_interval')->default(30)->after('prothom_alo_fetch_limit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (Schema::hasColumn('generalsettings', 'prothom_alo_fetch_interval')) {
                $table->dropColumn('prothom_alo_fetch_interval');
            }
        });
    }
};
