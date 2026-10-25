<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (! Schema::hasColumn('generalsettings', 'webpush_settings')) {
                $table->json('webpush_settings')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (Schema::hasColumn('generalsettings', 'webpush_settings')) {
                $table->dropColumn('webpush_settings');
            }
        });
    }
};
