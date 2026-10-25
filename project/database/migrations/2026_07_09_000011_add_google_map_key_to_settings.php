<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ngo_settings') && !Schema::hasColumn('ngo_settings', 'google_map_api_key')) {
            Schema::table('ngo_settings', function (Blueprint $table) {
                $table->string('google_map_api_key')->nullable()->after('sms_enabled');
                $table->boolean('live_tracking_enabled')->default(true)->after('google_map_api_key');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ngo_settings')) {
            Schema::table('ngo_settings', function (Blueprint $table) {
                $table->dropColumn(['google_map_api_key', 'live_tracking_enabled']);
            });
        }
    }
};
