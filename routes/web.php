<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MainController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\InsurancePolicyController;
use App\Http\Controllers\EmployeeDetailController;
use App\Http\Controllers\ManagerRequestController;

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

Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/dashboard');
    }
    return view('auth.login');
})->name('home');

Route::get('/leave-request', [ManagerRequestController::class, 'leaveEmployeeOrMemberAccountRequest'])->name('leave.request');    
Route::post('/generate-otp', [MainController::class, 'generateOtp'])->name('generate.otp');

Route::middleware(['auth', 'verified', 'role:admin|broker|organization|hr|employee'])->group(function () {
    Route::get('/dashboard', [MainController::class, 'dashboard'])->name('dashboard');
    Route::get('/employees/data/{companyId}', [EmployeeDetailController::class, 'getEmployees'])->name('employees.data');
    Route::get('/employees/preview/{employeeId}', [EmployeeDetailController::class, 'previewEmployee'])->name('employees.preview');

    Route::post('/edit-employee-member-details-modal', [ManagerRequestController::class, 'showEmployeeMemberEditDetailsModal'])->name('employees.editDetails.modal');
    Route::post('/add-employee-member-details-modal', [ManagerRequestController::class, 'showEmployeeMemberAddDetailsModal'])->name('employees.addDetails.modal');
    Route::post('/request-to-update-details', [ManagerRequestController::class, 'requestToUpdateDetails'])->name('employee.update.details');
    Route::post('/request-to-add-member-details', [ManagerRequestController::class, 'requestToAddMemberDetails'])->name('employee.add.member.details');
    Route::get('/all-raised-requests-data/{companyId}/{employeeId}/{type?}', [ManagerRequestController::class, 'getAllRaisedRequestsData'])->name('all.raised.requests.data');
    Route::post('/approved-raised-requests-data', [ManagerRequestController::class, 'approvedRaisedRequestsData'])->name('approved.raised.requests.data');
    Route::post('/employee/leave', [ManagerRequestController::class, 'leaveEmployee'])->name('employee.leave');
    Route::post('/employee/leave/modal', [ManagerRequestController::class, 'leaveEmployeeModal'])->name('employee.leave.modal');
    Route::post('/edit-raised-request-modal', [ManagerRequestController::class, 'editRaisedRequestModal'])->name('edit.raised.request.modal');
    Route::post('/view-raised-requests-data', [ManagerRequestController::class, 'viewRaisedRequestsData'])->name('view.raised.requests.data');
});


Route::middleware(['auth', 'verified', 'role:organization|hr|broker'])->group(function(){
    Route::post('/export-approved-requests-data', [ManagerRequestController::class, 'exportApprovedRequestsData'])->name('exportApprovedRequestsData');
    Route::post('/show-upload-health-card-modal', [EmployeeDetailController::class, 'showUploadHealthCardModal'])->name('show.upload.health.card.modal');
    Route::post('/upload-health-cards', [EmployeeDetailController::class, 'uploadHealthCards'])->name('upload.health.cards');
});

Route::middleware(['auth', 'verified', 'role:organization'])->group(function () {
    Route::post('/hr/create', [CompanyController::class, 'createHrAccount'])->name('hr.create');
    Route::post('/hr/store', [CompanyController::class, 'storeHrAccount'])->name('hr.store');
    Route::get('/hr/data/{companyId}', [CompanyController::class, 'getHrContent'])->name('hr.data');
});

Route::middleware(['auth', 'verified', 'role:organization|hr'])->group(function () {
    Route::get('/create-employee-account-request/{companyId}', [ManagerRequestController::class, 'createEmployeeAccountRequest'])->name('create.employee.account.request');
    Route::post('/employee/store', [ManagerRequestController::class, 'storeEmployeeAccountRequest'])->name('employee.store');
});

Route::middleware(['auth', 'verified', 'role:broker'])->group(function () {
    // Company Details
    Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company/store', [CompanyController::class, 'store'])->name('company.store');
    Route::post('/company/getCityState', [CompanyController::class, 'getCityState'])->name('company.getCityState');
    Route::get('/company/edit/{id}', [CompanyController::class, 'edit'])->name('company.edit');
    Route::get('/company/preview/{id}', [CompanyController::class, 'preview'])->name('company.preview');
    Route::get('/company/data', [CompanyController::class, 'getCompanyContent'])->name('company.data');
    
    // Insurance Policy Plan
    Route::get('/policy/create/{id}', [InsurancePolicyController::class, 'create'])->name('policyPlan.create');
    Route::post('/policy/store', [InsurancePolicyController::class, 'store'])->name('policyPlan.store');
    Route::get('/policy/edit/{id}', [InsurancePolicyController::class, 'edit'])->name('policyPlan.edit');
    Route::get('/policy/preview/{id}', [InsurancePolicyController::class, 'preview'])->name('policyPlan.preview');

    // Upload Employee Details
    Route::get('/employee/{id}', [InsurancePolicyController::class, 'createEmployee'])->name('employee.add');
    Route::post('/employee/import', [EmployeeDetailController::class, 'importEmployeeDetails'])->name('employee.import');

});

// Profile
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
Route::get('/change-password', [ProfileController::class, 'edit'])->name('change.password');

require __DIR__.'/auth.php';
