<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ngo_settings') && !Schema::hasColumn('ngo_settings', 'favicon')) {
            Schema::table('ngo_settings', function (Blueprint $table) {
                $table->string('favicon')->nullable()->after('logo');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ngo_settings') && Schema::hasColumn('ngo_settings', 'favicon')) {
            Schema::table('ngo_settings', function (Blueprint $table) {
                $table->dropColumn('favicon');
            });
        }
    }
};
