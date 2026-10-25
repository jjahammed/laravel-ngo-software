<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (! Schema::hasColumn('generalsettings', 'is_demo_mode')) {
                $table->boolean('is_demo_mode')->default(false)->after('version');
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (Schema::hasColumn('generalsettings', 'is_demo_mode')) {
                $table->dropColumn('is_demo_mode');
            }
        });
    }
};
