<?php

namespace Database\Seeders;

use App\Models\Ngo\AccountHead;
use App\Models\Ngo\Branch;
use App\Models\Ngo\NgoSetting;
use App\Models\Ngo\Scheme;
use Illuminate\Database\Seeder;

class NgoSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // NGO SETTINGS
        // ============================================================
        NgoSetting::updateOrCreate(['id' => 1], [
            'org_name' => 'বাংলাদেশ সমাজকল্যাণ সমিতি',
            'org_short_name' => 'BSS',
            'currency_symbol' => '৳',
            'currency_code' => 'BDT',
            'timezone' => 'Asia/Dhaka',
            'financial_year_start' => '01-01',
            'financial_year_end' => '12-31',
            'auto_logout_minutes' => 30,
            'sms_enabled' => 0,
        ]);

        // ============================================================
        // BRANCHES
        // ============================================================
        $headOffice = Branch::updateOrCreate(['code' => 'HO'], [
            'name' => 'প্রধান কার্যালয়',
            'address' => 'ঢাকা, বাংলাদেশ',
            'phone' => '02-XXXXXXXX',
            'manager_name' => 'সুপার অ্যাডমিন',
            'max_loan_limit' => 10000000,
            'max_savings_limit' => 50000000,
            'status' => 'active',
        ]);

        Branch::updateOrCreate(['code' => 'BR001'], [
            'name' => 'ঢাকা শাখা',
            'address' => 'মিরপুর, ঢাকা',
            'phone' => '01XXXXXXXXX',
            'manager_name' => 'শাখা ম্যানেজার ১',
            'max_loan_limit' => 2000000,
            'max_savings_limit' => 5000000,
            'status' => 'active',
        ]);

        Branch::updateOrCreate(['code' => 'BR002'], [
            'name' => 'চট্টগ্রাম শাখা',
            'address' => 'আগ্রাবাদ, চট্টগ্রাম',
            'phone' => '01XXXXXXXXX',
            'manager_name' => 'শাখা ম্যানেজার ২',
            'max_loan_limit' => 1500000,
            'max_savings_limit' => 3000000,
            'status' => 'active',
        ]);

        // ============================================================
        // SCHEMES
        // ============================================================
        $schemes = [
            // LOAN SCHEMES
            ['type' => 'loan', 'name' => 'সাধারণ ঋণ (৬ মাস)', 'code' => 'LOAN-6M', 'interest_rate' => 12, 'interest_method' => 'flat', 'duration_months' => 6, 'min_amount' => 5000, 'max_amount' => 100000, 'processing_fee_percent' => 1, 'late_fee_percent' => 2],
            ['type' => 'loan', 'name' => 'সাধারণ ঋণ (১ বছর)', 'code' => 'LOAN-12M', 'interest_rate' => 12, 'interest_method' => 'flat', 'duration_months' => 12, 'min_amount' => 10000, 'max_amount' => 500000, 'processing_fee_percent' => 1, 'late_fee_percent' => 2],
            ['type' => 'loan', 'name' => 'ক্ষুদ্র ব্যবসা ঋণ', 'code' => 'LOAN-BIZ', 'interest_rate' => 10, 'interest_method' => 'declining', 'duration_months' => 24, 'min_amount' => 50000, 'max_amount' => 2000000, 'processing_fee_percent' => 1.5, 'late_fee_percent' => 2],
            ['type' => 'loan', 'name' => 'কৃষি ঋণ', 'code' => 'LOAN-AGR', 'interest_rate' => 8, 'interest_method' => 'flat', 'duration_months' => 12, 'min_amount' => 5000, 'max_amount' => 200000, 'processing_fee_percent' => 0.5, 'late_fee_percent' => 1.5],

            // DPS SCHEMES
            ['type' => 'dps', 'name' => 'DPS ৩ বছর', 'code' => 'DPS-3Y', 'interest_rate' => 10, 'interest_method' => 'flat', 'duration_months' => 36, 'min_amount' => 500, 'max_amount' => 50000],
            ['type' => 'dps', 'name' => 'DPS ৫ বছর', 'code' => 'DPS-5Y', 'interest_rate' => 12, 'interest_method' => 'flat', 'duration_months' => 60, 'min_amount' => 500, 'max_amount' => 50000],

            // FDR SCHEMES
            ['type' => 'fdr', 'name' => 'FDR ১ বছর', 'code' => 'FDR-1Y', 'interest_rate' => 11, 'interest_method' => 'flat', 'duration_months' => 12, 'min_amount' => 50000, 'max_amount' => 10000000],
            ['type' => 'fdr', 'name' => 'FDR ২ বছর', 'code' => 'FDR-2Y', 'interest_rate' => 12.5, 'interest_method' => 'flat', 'duration_months' => 24, 'min_amount' => 100000, 'max_amount' => 10000000],

            // SAVINGS
            ['type' => 'savings', 'name' => 'সাধারণ সঞ্চয়', 'code' => 'SAV-GEN', 'interest_rate' => 5, 'interest_method' => 'flat', 'duration_months' => null, 'min_amount' => 0, 'max_amount' => 0],
        ];

        foreach ($schemes as $s) {
            Scheme::updateOrCreate(['code' => $s['code']], array_merge($s, ['status' => 'active']));
        }

        // ============================================================
        // CHART OF ACCOUNTS (Default heads)
        // ============================================================
        $heads = [
            // ASSETS
            ['type' => 'asset', 'code' => '1000', 'name' => 'সম্পদ (Assets)', 'level' => 1, 'is_system' => 1],
            ['type' => 'asset', 'code' => '1001', 'name' => 'নগদ টাকা', 'level' => 2, 'is_system' => 1, 'parent_code' => '1000'],
            ['type' => 'asset', 'code' => '1002', 'name' => 'ব্যাংক ব্যালেন্স', 'level' => 2, 'is_system' => 1, 'parent_code' => '1000'],
            ['type' => 'asset', 'code' => '1003', 'name' => 'ঋণ বিতরণ (Loan Receivable)', 'level' => 2, 'is_system' => 1, 'parent_code' => '1000'],
            ['type' => 'asset', 'code' => '1004', 'name' => 'সুদ প্রাপ্য', 'level' => 2, 'is_system' => 0, 'parent_code' => '1000'],

            // LIABILITIES
            ['type' => 'liability', 'code' => '2000', 'name' => 'দায় (Liabilities)', 'level' => 1, 'is_system' => 1],
            ['type' => 'liability', 'code' => '2001', 'name' => 'সদস্যদের সঞ্চয় (Member Savings)', 'level' => 2, 'is_system' => 1, 'parent_code' => '2000'],
            ['type' => 'liability', 'code' => '2002', 'name' => 'DPS দায়', 'level' => 2, 'is_system' => 0, 'parent_code' => '2000'],
            ['type' => 'liability', 'code' => '2003', 'name' => 'FDR দায়', 'level' => 2, 'is_system' => 0, 'parent_code' => '2000'],

            // EQUITY
            ['type' => 'equity', 'code' => '3000', 'name' => 'ইকুইটি (Equity)', 'level' => 1, 'is_system' => 1],
            ['type' => 'equity', 'code' => '3001', 'name' => 'শেয়ার মূলধন', 'level' => 2, 'is_system' => 1, 'parent_code' => '3000'],
            ['type' => 'equity', 'code' => '3002', 'name' => 'সংরক্ষিত তহবিল', 'level' => 2, 'is_system' => 0, 'parent_code' => '3000'],

            // INCOME
            ['type' => 'income', 'code' => '4000', 'name' => 'আয় (Income)', 'level' => 1, 'is_system' => 1],
            ['type' => 'income', 'code' => '4001', 'name' => 'ঋণের সুদ আয়', 'level' => 2, 'is_system' => 1, 'parent_code' => '4000'],
            ['type' => 'income', 'code' => '4002', 'name' => 'প্রসেসিং ফি আয়', 'level' => 2, 'is_system' => 0, 'parent_code' => '4000'],
            ['type' => 'income', 'code' => '4003', 'name' => 'জরিমানা আয়', 'level' => 2, 'is_system' => 0, 'parent_code' => '4000'],
            ['type' => 'income', 'code' => '4004', 'name' => 'অন্যান্য আয়', 'level' => 2, 'is_system' => 0, 'parent_code' => '4000'],

            // EXPENSE
            ['type' => 'expense', 'code' => '5000', 'name' => 'ব্যয় (Expense)', 'level' => 1, 'is_system' => 1],
            ['type' => 'expense', 'code' => '5001', 'name' => 'বেতন ও ভাতা', 'level' => 2, 'is_system' => 1, 'parent_code' => '5000'],
            ['type' => 'expense', 'code' => '5002', 'name' => 'অফিস ভাড়া', 'level' => 2, 'is_system' => 0, 'parent_code' => '5000'],
            ['type' => 'expense', 'code' => '5003', 'name' => 'সঞ্চয়ের সুদ ব্যয়', 'level' => 2, 'is_system' => 0, 'parent_code' => '5000'],
            ['type' => 'expense', 'code' => '5004', 'name' => 'অন্যান্য ব্যয়', 'level' => 2, 'is_system' => 0, 'parent_code' => '5000'],
        ];

        // First create all level-1 heads
        $codeToId = [];
        foreach ($heads as $h) {
            if ($h['level'] === 1) {
                $head = AccountHead::updateOrCreate(['code' => $h['code']], [
                    'type' => $h['type'], 'name' => $h['name'], 'level' => $h['level'], 'is_system' => $h['is_system'],
                ]);
                $codeToId[$h['code']] = $head->id;
            }
        }
        // Then create level-2 heads with parent_id
        foreach ($heads as $h) {
            if ($h['level'] === 2) {
                $parentId = $codeToId[$h['parent_code']] ?? null;
                $head = AccountHead::updateOrCreate(['code' => $h['code']], [
                    'type' => $h['type'], 'name' => $h['name'], 'level' => $h['level'],
                    'is_system' => $h['is_system'], 'parent_id' => $parentId,
                ]);
                $codeToId[$h['code']] = $head->id;
            }
        }

        $this->command->info('NGO seed data created successfully!');
        $this->command->info('Branches: ' . Branch::count());
        $this->command->info('Schemes: ' . Scheme::count());
        $this->command->info('Account Heads: ' . AccountHead::count());
    }
}
