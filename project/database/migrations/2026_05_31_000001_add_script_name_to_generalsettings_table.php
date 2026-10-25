<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (!Schema::hasColumn('generalsettings', 'script_name')) {
                $table->string('script_name', 120)->nullable()->after('version');
            }
        });

        if (Schema::hasColumn('generalsettings', 'script_name')) {
            $defaultName = env('UPDATE_SCRIPT_NAME', config('updater.script_name', 'Newspaper'));
            DB::table('generalsettings')
                ->where('id', 1)
                ->where(function ($q) {
                    $q->whereNull('script_name')->orWhere('script_name', '');
                })
                ->update(['script_name' => $defaultName]);
        }
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (Schema::hasColumn('generalsettings', 'script_name')) {
                $table->dropColumn('script_name');
            }
        });
    }
};
