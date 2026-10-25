<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fdr_accounts', function (Blueprint $table) {
            $table->string('plan_code', 30)->nullable()->unique()->after('account_number');
            $table->enum('account_type', ['individual', 'joint'])->default('individual')->after('scheme_id');
            $table->enum('deposit_tenure', ['3_months', '6_months', '1_year', '2_years', '3_years', '5_years', 'custom'])->default('1_year')->after('duration_months');
            $table->integer('custom_duration_months')->nullable()->after('deposit_tenure');
            $table->decimal('opening_balance', 15, 2)->default(0)->after('principal_amount');
            $table->boolean('auto_renewal')->default(false)->after('total_maturity');
            $table->enum('renewal_option', ['principal', 'principal_interest'])->default('principal')->after('auto_renewal');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'mobile_banking', 'cheque'])->default('cash')->after('renewal_option');
            $table->string('nominee_name')->nullable()->after('payment_method');
            $table->string('nominee_relation')->nullable()->after('nominee_name');
            $table->date('nominee_dob')->nullable()->after('nominee_relation');
            $table->enum('nominee_id_type', ['nid', 'birth_certificate', 'passport'])->nullable()->after('nominee_dob');
            $table->string('nominee_id_number', 50)->nullable()->after('nominee_id_type');
            $table->string('nominee_phone', 20)->nullable()->after('nominee_id_number');
            $table->text('nominee_address')->nullable()->after('nominee_phone');
            $table->string('nominee_photo')->nullable()->after('nominee_address');
            $table->string('nominee_nid_photo')->nullable()->after('nominee_photo');
            $table->text('closing_reason')->nullable()->after('close_date');
            $table->unsignedBigInteger('created_by')->nullable()->after('remarks');
        });

        // Update status enum to new values
        DB::statement("ALTER TABLE fdr_accounts MODIFY COLUMN status ENUM('pending','received','active','matured','closed','encashed','renewed') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::table('fdr_accounts', function (Blueprint $table) {
            $table->dropColumn([
                'plan_code', 'account_type', 'deposit_tenure', 'custom_duration_months',
                'opening_balance', 'auto_renewal', 'renewal_option', 'payment_method',
                'nominee_name', 'nominee_relation', 'nominee_dob', 'nominee_id_type',
                'nominee_id_number', 'nominee_phone', 'nominee_address', 'nominee_photo',
                'nominee_nid_photo', 'closing_reason', 'created_by',
            ]);
        });
        DB::statement("ALTER TABLE fdr_accounts MODIFY COLUMN status ENUM('active','matured','closed','renewed') NOT NULL DEFAULT 'active'");
    }
};
