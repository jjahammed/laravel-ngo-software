<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (!Schema::hasColumn('generalsettings', 'gemini_api_key')) {
                $table->string('gemini_api_key', 255)->nullable();
            }
            if (!Schema::hasColumn('generalsettings', 'prothom_alo_category_id')) {
                $table->unsignedBigInteger('prothom_alo_category_id')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (Schema::hasColumn('generalsettings', 'gemini_api_key')) {
                $table->dropColumn('gemini_api_key');
            }
            if (Schema::hasColumn('generalsettings', 'prothom_alo_category_id')) {
                $table->dropColumn('prothom_alo_category_id');
            }
        });
    }
};
