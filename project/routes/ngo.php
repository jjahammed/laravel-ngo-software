<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Ngo\DashboardController;
use App\Http\Controllers\Ngo\BranchController;
use App\Http\Controllers\Ngo\MemberController;
use App\Http\Controllers\Ngo\SavingsController;
use App\Http\Controllers\Ngo\LoanController;
use App\Http\Controllers\Ngo\AccountingController;
use App\Http\Controllers\Ngo\CollectionController;
use App\Http\Controllers\Ngo\HrController;
use App\Http\Controllers\Ngo\ReportController;
use App\Http\Controllers\Ngo\SmsController;
use App\Http\Controllers\Ngo\BackupController;
use App\Http\Controllers\Ngo\SettingsController;
use App\Http\Controllers\Ngo\LocationTrackingController;
use App\Http\Controllers\Ngo\ComplaintController;
use App\Http\Controllers\Ngo\NoticeController;
use App\Http\Controllers\Ngo\TaskController;
use App\Http\Controllers\Ngo\CashCloseController;
use App\Http\Controllers\Ngo\StatementRequestController;
use App\Http\Controllers\Ngo\CommunicationController;
use App\Http\Controllers\Ngo\DocumentController;

Route::prefix('ngo')->name('ngo.')->middleware(['auth:admin'])->group(function () {

    // ======================== DASHBOARD ========================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/notifications/read', [DashboardController::class, 'markNotificationRead'])->name('notifications.read');

    // ======================== BRANCHES ========================
    Route::prefix('branches')->name('branches.')->group(function () {
        Route::get('/', [BranchController::class, 'index'])->name('index');
        Route::get('/create', [BranchController::class, 'create'])->name('create');
        Route::post('/', [BranchController::class, 'store'])->name('store');
        Route::get('/{branch}/edit', [BranchController::class, 'edit'])->name('edit');
        Route::put('/{branch}', [BranchController::class, 'update'])->name('update');
        Route::delete('/{branch}', [BranchController::class, 'destroy'])->name('destroy');
    });

    // ======================== MEMBERS ========================
    Route::prefix('members')->name('members.')->group(function () {
        Route::get('/', [MemberController::class, 'index'])->name('index');
        Route::get('/create', [MemberController::class, 'create'])->name('create');
        Route::post('/', [MemberController::class, 'store'])->name('store');
        Route::get('/{member}', [MemberController::class, 'show'])->name('show');
        Route::get('/{member}/edit', [MemberController::class, 'edit'])->name('edit');
        Route::put('/{member}', [MemberController::class, 'update'])->name('update');
        Route::post('/{member}/kyc-verify', [MemberController::class, 'verifyKyc'])->name('kyc.verify');
        Route::post('/{member}/credentials', [MemberController::class, 'setCredentials'])->name('credentials');
        Route::get('/{member}/passbook', [MemberController::class, 'passbook'])->name('passbook');
    });

    // ======================== SAVINGS ========================
    Route::prefix('savings')->name('savings.')->group(function () {
        Route::get('/', [SavingsController::class, 'index'])->name('index');
        Route::post('/open', [SavingsController::class, 'openAccount'])->name('open');
        Route::get('/{account}', [SavingsController::class, 'show'])->name('show');
        Route::post('/{account}/deposit', [SavingsController::class, 'deposit'])->name('deposit');
        Route::post('/{account}/withdraw', [SavingsController::class, 'withdraw'])->name('withdraw');

        // DPS
        Route::get('/dps/list', [SavingsController::class, 'dpsIndex'])->name('dps.index');
        Route::get('/dps/create', [SavingsController::class, 'dpsCreate'])->name('dps.create');
        Route::post('/dps/open', [SavingsController::class, 'openDps'])->name('dps.open');
        Route::get('/dps/{account}', [SavingsController::class, 'dpsShow'])->name('dps.show');
        Route::post('/dps/installment/{installment}/pay', [SavingsController::class, 'payDpsInstallment'])->name('dps.installment.pay');

        // FDR
        Route::get('/fdr/list', [SavingsController::class, 'fdrIndex'])->name('fdr.index');
        Route::get('/fdr/create', [SavingsController::class, 'fdrCreate'])->name('fdr.create');
        Route::post('/fdr/open', [SavingsController::class, 'openFdr'])->name('fdr.open');
        Route::get('/fdr/{account}', [SavingsController::class, 'fdrShow'])->name('fdr.show');
        Route::get('/fdr/{account}/edit', [SavingsController::class, 'fdrEdit'])->name('fdr.edit');
        Route::put('/fdr/{account}', [SavingsController::class, 'fdrUpdate'])->name('fdr.update');
        Route::post('/fdr/{account}/status', [SavingsController::class, 'fdrUpdateStatus'])->name('fdr.status');
    });

    // ======================== LOANS ========================
    Route::prefix('loans')->name('loans.')->group(function () {
        Route::get('/', [LoanController::class, 'index'])->name('index');
        Route::get('/applications', [LoanController::class, 'applications'])->name('applications');
        Route::get('/apply', [LoanController::class, 'applyCreate'])->name('apply');
        Route::post('/apply', [LoanController::class, 'applyStore'])->name('apply.store');
        Route::get('/application/{application}', [LoanController::class, 'applicationShow'])->name('application.show');
        Route::post('/application/{application}/verify', [LoanController::class, 'verify'])->name('application.verify');
        Route::post('/application/{application}/approve', [LoanController::class, 'approve'])->name('application.approve');
        Route::post('/application/{application}/reject', [LoanController::class, 'reject'])->name('application.reject');
        Route::get('/application/{application}/disburse', [LoanController::class, 'disburseForm'])->name('disburse.form');
        Route::post('/application/{application}/disburse', [LoanController::class, 'disburse'])->name('disburse');
        Route::get('/defaulters', [LoanController::class, 'defaulters'])->name('defaulters');
        Route::get('/{loan}', [LoanController::class, 'show'])->name('show');
        Route::post('/{loan}/repay', [LoanController::class, 'repay'])->name('repay');
    });

    // ======================== ACCOUNTING ========================
    Route::prefix('accounting')->name('accounting.')->group(function () {
        Route::get('/chart', [AccountingController::class, 'chartOfAccounts'])->name('chart');
        Route::post('/chart', [AccountingController::class, 'createHead'])->name('chart.store');
        Route::get('/vouchers', [AccountingController::class, 'vouchers'])->name('vouchers');
        Route::get('/vouchers/create', [AccountingController::class, 'createVoucher'])->name('voucher.create');
        Route::post('/vouchers', [AccountingController::class, 'storeVoucher'])->name('voucher.store');
        Route::get('/vouchers/{voucher}', [AccountingController::class, 'showVoucher'])->name('voucher.show');
        Route::get('/bank-accounts', [AccountingController::class, 'bankAccounts'])->name('bank_accounts');
        Route::post('/bank-accounts', [AccountingController::class, 'storeBankAccount'])->name('bank_account.store');
        Route::get('/fund-transfers', [AccountingController::class, 'fundTransfers'])->name('fund_transfers');
        Route::post('/fund-transfers', [AccountingController::class, 'storeFundTransfer'])->name('fund_transfer.store');
    });

    // ======================== FIELD COLLECTION ========================
    Route::prefix('collection')->name('collection.')->group(function () {
        Route::get('/centers', [CollectionController::class, 'centers'])->name('centers');
        Route::get('/centers/create', [CollectionController::class, 'createCenter'])->name('center.create');
        Route::post('/centers', [CollectionController::class, 'storeCenter'])->name('center.store');
        Route::get('/centers/{center}/edit', [CollectionController::class, 'editCenter'])->name('center.edit');
        Route::put('/centers/{center}', [CollectionController::class, 'updateCenter'])->name('center.update');
        Route::get('/sheets', [CollectionController::class, 'sheets'])->name('sheets');
        Route::get('/sheets/create', [CollectionController::class, 'createSheet'])->name('sheet.create');
        Route::post('/sheets', [CollectionController::class, 'storeSheet'])->name('sheet.store');
        Route::get('/sheets/{sheet}/entry', [CollectionController::class, 'sheetEntry'])->name('sheet.entry');
        Route::post('/sheets/{sheet}/save-entries', [CollectionController::class, 'saveEntries'])->name('sheet.entries.save');
        Route::post('/sheets/{sheet}/verify', [CollectionController::class, 'verifySheet'])->name('sheet.verify');
        Route::get('/sheets/{sheet}/print', [CollectionController::class, 'printSheet'])->name('sheet.print');
    });

    // ======================== HR & PAYROLL ========================
    Route::prefix('hr')->name('hr.')->group(function () {
        Route::get('/employees', [HrController::class, 'employees'])->name('employees');
        Route::get('/employees/create', [HrController::class, 'createEmployee'])->name('employee.create');
        Route::post('/employees', [HrController::class, 'storeEmployee'])->name('employee.store');
        Route::get('/employees/{employee}/edit', [HrController::class, 'editEmployee'])->name('employee.edit');
        Route::put('/employees/{employee}', [HrController::class, 'updateEmployee'])->name('employee.update');
        Route::post('/employees/{employee}/credentials', [HrController::class, 'setCredentials'])->name('employee.credentials');
        Route::get('/attendance', [HrController::class, 'attendance'])->name('attendance');
        Route::get('/attendance/list', [HrController::class, 'attendanceList'])->name('attendance.list');
        Route::post('/attendance', [HrController::class, 'saveAttendance'])->name('attendance.save');
        Route::get('/location', [LocationTrackingController::class, 'index'])->name('location.index');
        Route::get('/location/live-map', [LocationTrackingController::class, 'liveMap'])->name('location.map');
        Route::get('/location/map-data', [LocationTrackingController::class, 'mapData'])->name('location.map_data');
        Route::get('/location/create', [LocationTrackingController::class, 'create'])->name('location.create');
        Route::get('/location/check-in-page', [LocationTrackingController::class, 'checkInForm'])->name('location.checkin_page');
        Route::post('/location', [LocationTrackingController::class, 'store'])->name('location.store');
        Route::post('/location/check-in', [LocationTrackingController::class, 'checkIn'])->name('location.checkin');
        Route::get('/location/{tracking}', [LocationTrackingController::class, 'show'])->name('location.show');
        Route::post('/location/{tracking}/check-out', [LocationTrackingController::class, 'checkOut'])->name('location.checkout');
        Route::get('/salary', [HrController::class, 'salarySheets'])->name('salary_sheets');
        Route::post('/salary/generate', [HrController::class, 'generateSalarySheet'])->name('salary.generate');
        Route::get('/salary/{sheet}', [HrController::class, 'showSalarySheet'])->name('salary.show');
        Route::get('/leaves', [HrController::class, 'leaves'])->name('leaves');
        Route::get('/leaves/{leave}', [HrController::class, 'showLeave'])->name('leave.show');
        Route::post('/leaves', [HrController::class, 'storeLeave'])->name('leave.store');
        Route::post('/leaves/{leave}/approve', [HrController::class, 'approveLeave'])->name('leave.approve');
        Route::post('/leaves/{leave}/reject', [HrController::class, 'rejectLeave'])->name('leave.reject');
    });

    // ======================== REPORTS ========================
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'hub'])->name('hub');
        Route::get('/{category}/{type}', [ReportController::class, 'report'])->name('show');
        Route::get('/collection', [ReportController::class, 'collectionReport'])->name('collection');
        Route::get('/defaulters', [ReportController::class, 'defaulterList'])->name('defaulters');
        Route::get('/member-statement', [ReportController::class, 'memberStatement'])->name('member_statement');
        Route::get('/cash-book', [ReportController::class, 'cashBook'])->name('cash_book');
        Route::get('/trial-balance', [ReportController::class, 'trialBalance'])->name('trial_balance');
        Route::get('/balance-sheet', [ReportController::class, 'balanceSheet'])->name('balance_sheet');
        Route::get('/income-expense', [ReportController::class, 'incomeExpense'])->name('income_expense');
        Route::get('/branch-performance', [ReportController::class, 'branchPerformance'])->name('branch_performance');
    });

    // ======================== COMPLAINTS / SUPPORT ========================
    Route::prefix('complaints')->name('complaints.')->group(function () {
        Route::get('/', [ComplaintController::class, 'index'])->name('index');
        Route::get('/create', [ComplaintController::class, 'create'])->name('create');
        Route::post('/', [ComplaintController::class, 'store'])->name('store');
        Route::get('/{ticket}', [ComplaintController::class, 'show'])->name('show');
        Route::get('/{ticket}/edit', [ComplaintController::class, 'edit'])->name('edit');
        Route::put('/{ticket}', [ComplaintController::class, 'update'])->name('update');
        Route::post('/{ticket}/status', [ComplaintController::class, 'updateStatus'])->name('status');
    });

    // ======================== NOTICES ========================
    Route::prefix('notices')->name('notices.')->group(function () {
        Route::get('/', [NoticeController::class, 'index'])->name('index');
        Route::get('/create', [NoticeController::class, 'create'])->name('create');
        Route::post('/', [NoticeController::class, 'store'])->name('store');
        Route::get('/{notice}', [NoticeController::class, 'show'])->name('show');
        Route::get('/{notice}/edit', [NoticeController::class, 'edit'])->name('edit');
        Route::put('/{notice}', [NoticeController::class, 'update'])->name('update');
        Route::post('/{notice}/publish', [NoticeController::class, 'publish'])->name('publish');
    });

    // ======================== TASKS ========================
    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('index');
        Route::get('/create', [TaskController::class, 'create'])->name('create');
        Route::post('/', [TaskController::class, 'store'])->name('store');
        Route::get('/{task}', [TaskController::class, 'show'])->name('show');
        Route::post('/{task}/status', [TaskController::class, 'updateStatus'])->name('status');
    });

    // ======================== CASH CLOSE ========================
    Route::prefix('cash-close')->name('cash_close.')->group(function () {
        Route::get('/', [CashCloseController::class, 'index'])->name('index');
        Route::get('/create', [CashCloseController::class, 'create'])->name('create');
        Route::post('/', [CashCloseController::class, 'store'])->name('store');
        Route::get('/{cashClose}', [CashCloseController::class, 'show'])->name('show');
        Route::post('/{cashClose}/approve', [CashCloseController::class, 'approve'])->name('approve');
    });

    // ======================== STATEMENT REQUESTS ========================
    Route::prefix('statement-requests')->name('statement_requests.')->group(function () {
        Route::get('/', [StatementRequestController::class, 'index'])->name('index');
        Route::get('/create', [StatementRequestController::class, 'create'])->name('create');
        Route::post('/', [StatementRequestController::class, 'store'])->name('store');
        Route::get('/{statementRequest}', [StatementRequestController::class, 'show'])->name('show');
        Route::post('/{statementRequest}/status', [StatementRequestController::class, 'updateStatus'])->name('status');
    });

    // ======================== COMMUNICATION ========================
    Route::prefix('communication')->name('communication.')->group(function () {
        Route::get('/sms-history', [CommunicationController::class, 'smsHistory'])->name('sms_history');
        Route::get('/email-history', [CommunicationController::class, 'emailHistory'])->name('email_history');
        Route::get('/email-compose', [CommunicationController::class, 'emailCompose'])->name('email_compose');
        Route::post('/email-send', [CommunicationController::class, 'sendEmail'])->name('email_send');
    });

    // ======================== DOCUMENTS ========================
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('/create', [DocumentController::class, 'create'])->name('create');
        Route::post('/', [DocumentController::class, 'store'])->name('store');
        Route::get('/{document}', [DocumentController::class, 'show'])->name('show');
        Route::post('/{document}/status', [DocumentController::class, 'updateStatus'])->name('status');
    });

    // ======================== SMS ========================
    Route::prefix('sms')->name('sms.')->group(function () {
        Route::get('/', [SmsController::class, 'index'])->name('index');
        Route::get('/compose', [SmsController::class, 'compose'])->name('compose');
        Route::post('/send', [SmsController::class, 'send'])->name('send');
    });

    // ======================== BACKUP ========================
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::post('/create', [BackupController::class, 'create'])->name('create');
        Route::get('/{backup}/download', [BackupController::class, 'download'])->name('download');
        Route::delete('/{backup}', [BackupController::class, 'destroy'])->name('destroy');
    });

    // ======================== SETTINGS ========================
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingsController::class, 'index'])->name('index');
        Route::post('/', [SettingsController::class, 'update'])->name('update');
        Route::get('/schemes', [SettingsController::class, 'schemes'])->name('schemes');
        Route::get('/schemes/create', [SettingsController::class, 'createScheme'])->name('scheme.create');
        Route::post('/schemes', [SettingsController::class, 'storeScheme'])->name('scheme.store');
        Route::get('/schemes/{scheme}/edit', [SettingsController::class, 'editScheme'])->name('scheme.edit');
        Route::put('/schemes/{scheme}', [SettingsController::class, 'updateScheme'])->name('scheme.update');
        Route::get('/audit-logs', [SettingsController::class, 'auditLogs'])->name('audit_logs');
    });
});
