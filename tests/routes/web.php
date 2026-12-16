<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CaseRegistrationController;
use App\Http\Controllers\NextCaseScheduleController;
use App\Http\Controllers\DateRangeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserRegisterController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserAjaxController;
use App\Http\Controllers\AdvocateController;
use App\Http\Controllers\AdvocateAjaxController;
use App\Http\Controllers\SecretaryController;
use App\Http\Controllers\SecretaryAjaxController;
use App\Http\Controllers\ChangePasswordController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->intended('login');
    // return view('welcome');
    // return view('admin.index');
});

Route::resource('login',LoginController::class);
Route::resource('register', UserRegisterController::class);

Route::resource('/dashboard',DashboardController::class)->except('edit', 'show', 'create','store','update','destroy');



Route::group(['prefix'=>'dashboard','middleware' =>['auth']],function(){
    Route::get('case/delete/{id}', [CaseRegistrationController::class, 'caseDelete'])->name('case.delete');
    Route::post('case/store-next-case',[NextCaseScheduleController::class,'nextCaseStore'])->name('nextcase_store');
    Route::post('case/update-next-case',[NextCaseScheduleController::class,'nextCaseUpdate'])->name('nextcase_update');
    Route::get('case/details/{id}',[NextCaseScheduleController::class,'details'])->name('case.details');
    Route::get('case/download/{id}',[NextCaseScheduleController::class,'caseDownload'])->name('case.download');
    Route::get('case/nextdate/{id}/edit',[NextCaseScheduleController::class,'nextdateEdit'])->name('nextdate.edit');
    Route::get('case/next-date/{id}',[CaseRegistrationController::class,'nextDate'])->name('case.next_date');
    Route::get('cort/report',[CaseRegistrationController::class,'cortReport'])->name('cort.report');
    Route::resource('case',CaseRegistrationController::class);
    Route::get('cortajax/report',[DateRangeController::class,'cortReport'])->name('cortajax.report');
    Route::get('cortreportpdf/download/{id}',[DateRangeController::class,'cortPdfReportDownload'])->name('cortreportpdf.download');

    Route::get('clientreportpdf/download/{id}',[DateRangeController::class,'clientPdfReportDownload'])->name('clientreportpdf.download');

    Route::resource('daterange', DateRangeController::class);

    Route::get('/logout', [LoginController::class, 'logout'])->name('user.logout');
    Route::get('user/details/{id}',[UserController::class,'details'])->name('user.details');
    Route::get('user/delete/{id}', [UserController::class, 'userDelete'])->name('user.delete');
    Route::get('user/profile', [UserController::class, 'userProfile'])->name('user.profile');
    Route::get('referenceuser/report',[UserController::class,'referenceUserReport'])->name('referenceuser.report');
    
    Route::resource('user', UserController::class);

    Route::get('advocate/delete/{id}', [AdvocateController::class, 'advocateDelete'])->name('advocate.delete');
    Route::get('advocate/details/{id}',[AdvocateController::class,'details'])->name('advocate.details');
    Route::resource('advocate', AdvocateController::class);
    Route::resource('advocateajax', AdvocateAjaxController::class);

    Route::get('secretary/delete/{id}', [SecretaryController::class, 'secretaryDelete'])->name('secretary.delete');
    Route::get('secretary/details/{id}',[SecretaryController::class,'details'])->name('secretary.details');
    Route::resource('secretary', SecretaryController::class);
    Route::resource('secretaryajax', SecretaryAjaxController::class);



    Route::get('userajax/details/{id}',[UserAjaxController::class,'details'])->name('userajax.details');
    Route::get('userajax/delete/{id}', [UserAjaxController::class, 'userDelete'])->name('userajax.delete');
   
    Route::get('referenceuserajax/report',[UserAjaxController::class,'referenceUserReport'])->name('referenceuserajax.report');

    Route::resource('userajax', UserAjaxController::class);


    Route::get('change/password',[ChangePasswordController::class,'index'])->name('change.password');
    Route::post('update/password',[ChangePasswordController::class,'passwordUpdate'])->name('update.password');
});

Route::get('forget-password',[ChangePasswordController::class,'forgetPassword'])->name('forget.password');
Route::post('forgetpassword-sendlink',[ChangePasswordController::class,'forgetPasswordSendLink'])->name('forgetpassword.sendlink');
Route::get('reset-password/{reset_code}',[ChangePasswordController::class,'resetPasswordView']);
Route::post('update/reset-password',[ChangePasswordController::class,'resetPassword'])->name('update.resetpassword');


