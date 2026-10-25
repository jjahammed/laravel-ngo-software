<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (! Schema::hasColumn('generalsettings', 'is_epaper')) {
                $table->tinyInteger('is_epaper')->default(0)->after('is_live_tv');
            }
            if (! Schema::hasColumn('generalsettings', 'epaper_title')) {
                $table->string('epaper_title', 120)->nullable()->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->after('is_epaper');
            }
            if (! Schema::hasColumn('generalsettings', 'epaper_link')) {
                $table->string('epaper_link', 500)->nullable()->after('epaper_title');
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            foreach (['epaper_link', 'epaper_title', 'is_epaper'] as $column) {
                if (Schema::hasColumn('generalsettings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
