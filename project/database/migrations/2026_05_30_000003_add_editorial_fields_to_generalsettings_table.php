<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            if (!Schema::hasColumn('generalsettings', 'editor_publisher')) {
                $table->string('editor_publisher', 255)->nullable()->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->after('contact_phone');
            }
            if (!Schema::hasColumn('generalsettings', 'executive_editor')) {
                $table->string('executive_editor', 255)->nullable()->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->after('editor_publisher');
            }
            if (!Schema::hasColumn('generalsettings', 'news_editor')) {
                $table->string('news_editor', 255)->nullable()->charset('utf8mb4')->collation('utf8mb4_unicode_ci')->after('executive_editor');
            }
        });
    }

    public function down(): void
    {
        Schema::table('generalsettings', function (Blueprint $table) {
            foreach (['news_editor', 'executive_editor', 'editor_publisher'] as $column) {
                if (Schema::hasColumn('generalsettings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
