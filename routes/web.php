<?
use App\Http\Controllers\{
    AuthController, BranchController, StaffController, CustomerController,
    AccountController, LoanController, TransactionController, NotificationController, ReportController, SettingController
};

Route::prefix('staff')->group(function(){
    Route::get('login',[AuthController::class,'showLogin'])->name('staff.login');
    Route::post('login',[AuthController::class,'login']);
    Route::middleware(['auth:staff'])->group(function(){
        Route::post('logout',[AuthController::class,'logout']);
        Route::get('dashboard',[ReportController::class,'branchSummary']); // example

        Route::resource('branches', BranchController::class)->middleware('role:national_admin');
        Route::resource('staff', StaffController::class)->middleware('role:national_admin,branch_manager');
        Route::resource('customers', CustomerController::class); // controllers enforce access
        Route::post('customers/{customer}/reset-password',[CustomerController::class,'resetPassword'])->middleware('role:branch_manager,national_admin,teller');
        Route::post('accounts/{account}/deposit',[AccountController::class,'deposit'])->middleware('role:teller,branch_manager,national_admin');
        Route::post('accounts/{account}/withdraw',[AccountController::class,'withdraw'])->middleware('role:teller,branch_manager,national_admin');

        Route::get('loans',[LoanController::class,'index']);
        Route::post('loans/{loan}/approve',[LoanController::class,'approve'])->middleware('role:loan_officer,branch_manager,national_admin');
        Route::post('loans/{loan}/disburse',[LoanController::class,'disburse'])->middleware('role:branch_manager,national_admin');

        Route::get('transactions',[TransactionController::class,'index']);
        Route::post('notifications/send/{customer}',[NotificationController::class,'sendToCustomer'])->middleware('role:branch_manager,national_admin');
        Route::get('reports/branch/{branch}', [ReportController::class,'branchSummary'])->middleware('role:branch_manager,national_admin');
        Route::get('settings',[SettingController::class,'index'])->middleware('role:national_admin');
        Route::post('settings',[SettingController::class,'update'])->middleware('role:national_admin');
    });
});

Route::prefix('customer')->group(function(){
    Route::get('login',[App\Http\Controllers\CustomerAuthController::class,'showLogin']);
    Route::post('login',[App\Http\Controllers\CustomerAuthController::class,'login']);
    Route::middleware('auth:customer')->group(function(){
        Route::get('dashboard',[App\Http\Controllers\CustomerDashboardController::class,'index']);
        Route::post('loans/apply',[LoanController::class,'apply']); // or separate customer loan controller
        Route::get('transactions',[TransactionController::class,'customerIndex']);
        Route::post('profile/reset-password',[App\Http\Controllers\CustomerProfileController::class,'resetPassword']);
    });
});