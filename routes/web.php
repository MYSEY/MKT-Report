<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admins\RoleController;
use App\Http\Controllers\Admins\UserController;
use App\Http\Controllers\Admins\CategoryController;
use App\Http\Controllers\Admins\DashboardController;
use App\Http\Controllers\Admins\PermissionController;
use App\Http\Controllers\Admins\COPerformanceController;
use App\Http\Controllers\Admins\GLBalanceController;
use App\Http\Controllers\Admins\LoandDetailListingController;
use App\Http\Controllers\Admins\NetworkEmployeeController;
use App\Http\Controllers\Admins\SaleRecordController;
use App\Http\Controllers\Admins\TMGController;
use App\Http\Controllers\Admins\BranchCodeController;
use App\Http\Controllers\Admins\InterestIncomeController;
use App\Http\Controllers\Admins\PositionController;
use App\Http\Controllers\Admins\LoanInactiveController;
use App\Http\Controllers\Admins\LoanDisbursementController;
use App\Http\Controllers\Admins\VeryfyRepaymentAgentController;
use App\Http\Controllers\Admins\PdfToExcelController;
use App\Http\Controllers\Admins\CreditUnderwritingController;
use App\Http\Controllers\Admins\DBTableController;
use App\Http\Controllers\Admins\JournalDeController;
use App\Http\Controllers\Admins\CollectionSheetController;
use App\Http\Controllers\Admins\PenaltyArrearsController;
use App\Http\Controllers\Admins\MKTTableSetupController;
use App\Http\Controllers\Admins\PDDateController;
use App\Http\Controllers\Admins\LoanContractController;
use App\Http\Controllers\Admins\CommercialAccountController;
use App\Http\Controllers\Admins\CommercialOwnerController;
use App\Http\Controllers\Admins\CollectionController;
use App\Http\Controllers\Admins\CurrencyController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login']);

Auth::routes();
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::prefix('setting')->group(function () {
        Route::resource('category', CategoryController::class);
        Route::resource('permission', PermissionController::class);
        Route::resource('role', RoleController::class);
        Route::get('user', [UserController::class, 'index']);
    });
    Route::prefix('configuration')->group(function () {
        Route::resource('interest-income', InterestIncomeController::class);
        Route::resource('branch-code', BranchCodeController::class);
        Route::post('interest-income/import', [InterestIncomeController::class, 'import']);
        Route::resource('position', PositionController::class);

        Route::get('mkt-table-setup',                 [MKTTableSetupController::class, 'index'])->name('mkt-table-setup.index');
        Route::get('mkt-table-setup/data',            [MKTTableSetupController::class, 'data'])->name('mkt-table-setup.data');
        Route::get('mkt-table-setup/available',       [MKTTableSetupController::class, 'available'])->name('mkt-table-setup.available');
        Route::post('mkt-table-setup',                [MKTTableSetupController::class, 'store'])->name('mkt-table-setup.store');
        Route::put('mkt-table-setup/{id}',            [MKTTableSetupController::class, 'update'])->name('mkt-table-setup.update');
        Route::post('mkt-table-setup/{id}/toggle',    [MKTTableSetupController::class, 'toggle'])->name('mkt-table-setup.toggle');
        Route::delete('mkt-table-setup/{id}',         [MKTTableSetupController::class, 'destroy'])->name('mkt-table-setup.destroy');
    });
    Route::prefix('mkt-report')->group(function () {
        Route::get('credit-underwriting',[CreditUnderwritingController::class,'index']);
        Route::get('credit-underwriting/download',[CreditUnderwritingController::class,'download'])->name('credit-underwriting.download');

        Route::get('cbc-none-equriry',[CreditUnderwritingController::class,'CBCNoneEquriry']);
        Route::get('cbc-none-equriry/download',[CreditUnderwritingController::class,'CBCNoneEquriryDownload'])->name('cbc-none-equriry.download');

        // Route::get('loan/detail',[LoandDetailListingController::class,'loanDetailListing']);
        Route::match(['get', 'post'], 'loan/detail', [LoandDetailListingController::class, 'loanDetailListing']);
        Route::get('loan/detail/download',[LoandDetailListingController::class,'download'])->name('loan.detail.download');
        Route::get('co-performance',[COPerformanceController::class,'coPerformance']);
        Route::get('co-performance/download',[COPerformanceController::class,'coPerformanceDownload']);
        Route::get('sale-record',[SaleRecordController::class,'index']);
        Route::get('sale-record/download',[SaleRecordController::class,'exportExcel']);
        Route::get('sale-record/downloads',[SaleRecordController::class,'exportExcelAll']);

        Route::get('sale-record-exemption',[SaleRecordController::class,'indexExemption']);
        Route::get('sale-record-console',[SaleRecordController::class,'indexConsole']);
        Route::get('sale-record-excs/download',[SaleRecordController::class,'exportExCsExcel']);

        Route::get('trial-balance',[SaleRecordController::class,'indexTrialBalance']);

        Route::get('gl-balance', [GLBalanceController::class, 'index'])->name('mkt.gl.balance');
        Route::get('gl-detail/{id}', [GLBalanceController::class, 'detail'])->name('mkt.gl.detail');
        
        Route::get('loan-inactive',[LoanInactiveController::class,'index']);
        // Route::get('loan-inactive/download',[LoanInactiveController::class,'export']);
        Route::get('loan-inactive/download',[LoanInactiveController::class,'exportInactive']);

        Route::get('loan-disbursement',[LoanDisbursementController::class,'index']);

        Route::get('journal-de',[JournalDeController::class,'index']);
        Route::get('journal-de/download',[JournalDeController::class,'download'])->name('journal-de.download');
        Route::get('collection-sheet',[CollectionSheetController::class,'index']);
        Route::get('collection-sheet/download',[CollectionSheetController::class,'download'])->name('collection-sheet.download');

        Route::get('collection',[CollectionController::class,'index']);
        Route::get('collection/download',[CollectionController::class,'download'])->name('collection.download');

        Route::get('currency-de',[CurrencyController::class,'index']);
        Route::get('currency-de/download',[CurrencyController::class,'download'])->name('currency-de.download');

        Route::get('pd-date',[PDDateController::class,'index']);
        Route::get('pd-date/download',[PDDateController::class,'download'])->name('admin/mkt-report/pd-date.download');

        Route::get('loan-contract',[LoanContractController::class,'index']);
        Route::get('loan-contract/download',[LoanContractController::class,'download'])->name('admin/mkt-report/loan-contract.download');

        
        Route::get('veryfy/repayment/agent',[VeryfyRepaymentAgentController::class,'index']);
        Route::get('veryfy/repayment/agent/monthly',[VeryfyRepaymentAgentController::class,'verifyRepaymentAgentMonthly']);
        Route::get('veryfy/repayment/agent/detail/{id}',[VeryfyRepaymentAgentController::class,'verifyRepaymentDetail']);
        Route::post('veryfy/repayment/agent/import',[VeryfyRepaymentAgentController::class,'importVeryfyRepaymentAgent']);
        Route::get('veryfy/repayment/agent/download/morakot/{id}',[VeryfyRepaymentAgentController::class,'downloadToMorakot']);
        Route::get('veryfy/repayment/agent/download/branch/{id}',[VeryfyRepaymentAgentController::class,'downloadToBranch']);
        Route::get('veryfy/repayment/agent/check-delete', [VeryfyRepaymentAgentController::class, 'checkDelete']);
        Route::delete('veryfy/repayment/agent/destroy/{id}', [VeryfyRepaymentAgentController::class, 'destroy']);

        Route::get('penalty-arrears', [PenaltyArrearsController::class, 'index'])->name('mkt.penalty.arrears');

        Route::get('db-tables/columns',       [DBTableController::class, 'columns']);
        Route::post('db-tables/export-check', [DBTableController::class, 'exportCheck']);
        Route::post('db-tables/export',   [DBTableController::class, 'export']);
        Route::post('db-tables',              [DBTableController::class, 'data']);

        Route::get('db-tables', [DBTableController::class, 'index']);

        Route::get('cbc/commercial/account', [CommercialAccountController::class, 'index']);
        Route::get('cbc/commercial/owner', [CommercialOwnerController::class, 'index']);
        
    });
    Route::prefix('hr-report')->group(function () {
        Route::get('network-employee',[NetworkEmployeeController::class,'index']);
        Route::get('network-employee/download',[NetworkEmployeeController::class,'exportExcel'])->name('hr-reports.network_employee_export');

        Route::get('tmg',[TMGController::class,'index']);
        Route::get('tmg/download',[TMGController::class,'exportExcel'])->name('hr-reports.TMG_report');
    });

    Route::get('/pdf-to-excel', [PdfToExcelController::class, 'index'])->name('pdf-to-excel.index');
    Route::post('/pdf-to-excel/convert', [PdfToExcelController::class, 'convert'])->name('pdf-to-excel.convert');
});
