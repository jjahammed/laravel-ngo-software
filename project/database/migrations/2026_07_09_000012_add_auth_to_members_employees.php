<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('members')) {
            Schema::table('members', function (Blueprint $table) {
                if (!Schema::hasColumn('members', 'password')) $table->string('password')->nullable()->after('email');
                if (!Schema::hasColumn('members', 'login_enabled')) $table->boolean('login_enabled')->default(true)->after('password');
                if (!Schema::hasColumn('members', 'last_login_at')) $table->timestamp('last_login_at')->nullable();
                if (!Schema::hasColumn('members', 'remember_token')) $table->string('remember_token', 100)->nullable();
            });

            // Default password = phone (so members can log in immediately, then change it)
            DB::table('members')->whereNull('password')->get()->each(function ($m) {
                $pass = $m->phone ?: 'member123';
                DB::table('members')->where('id', $m->id)->update(['password' => Hash::make($pass)]);
            });
        }

        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table) {
                if (!Schema::hasColumn('employees', 'password')) $table->string('password')->nullable()->after('email');
                if (!Schema::hasColumn('employees', 'login_enabled')) $table->boolean('login_enabled')->default(true)->after('password');
                if (!Schema::hasColumn('employees', 'last_login_at')) $table->timestamp('last_login_at')->nullable();
                if (!Schema::hasColumn('employees', 'remember_token')) $table->string('remember_token', 100)->nullable();
            });

            DB::table('employees')->whereNull('password')->get()->each(function ($e) {
                $pass = $e->phone ?: 'staff123';
                DB::table('employees')->where('id', $e->id)->update(['password' => Hash::make($pass)]);
            });
        }
    }

    public function down(): void
    {
        foreach (['members', 'employees'] as $t) {
            if (Schema::hasTable($t)) {
                Schema::table($t, function (Blueprint $table) {
                    foreach (['password', 'login_enabled', 'last_login_at', 'remember_token'] as $col) {
                        if (Schema::hasColumn($table->getTable(), $col)) $table->dropColumn($col);
                    }
                });
            }
        }
    }
};
