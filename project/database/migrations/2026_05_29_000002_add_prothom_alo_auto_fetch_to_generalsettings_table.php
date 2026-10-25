<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (!Schema::hasColumn('generalsettings', 'prothom_alo_auto_fetch')) {
                $table->boolean('prothom_alo_auto_fetch')->default(0);
            }
            if (!Schema::hasColumn('generalsettings', 'prothom_alo_fetch_limit')) {
                $table->unsignedSmallInteger('prothom_alo_fetch_limit')->default(10);
            }
            if (!Schema::hasColumn('generalsettings', 'prothom_alo_last_run_at')) {
                $table->timestamp('prothom_alo_last_run_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            foreach (['prothom_alo_auto_fetch', 'prothom_alo_fetch_limit', 'prothom_alo_last_run_at'] as $col) {
                if (Schema::hasColumn('generalsettings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
