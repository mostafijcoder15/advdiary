<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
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
use App\Http\Controllers\CronEveryDayController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ModalController;
use App\Http\Controllers\PushNotificationController;
use App\Http\Controllers\CronJobController;
use App\Http\Controllers\SubContentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupportTokenController;
use App\Http\Controllers\BkashTokenizePaymentController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\BookController;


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

Route::get('/clear-all', function() {
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('clear-compiled');
    Artisan::call('config:cache');
    Artisan::call('config:clear');
    return "All is cleared";
});

Route::get('/', function () {
    return redirect()->intended('login');
    // return view('welcome');
    // return view('admin.index');
});

Route::get('privacy-policy',[HomeController::class,'privacy_policy']);
Route::get('delete-account',[HomeController::class,'delete_account']);
Route::get('api/auth/delete-user-data', [HomeController::class, 'delete_user_data']);
// Route::resource('login',LoginController::class);



Route::middleware(['web'])->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login.show');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');
});


Route::resource('register', UserRegisterController::class);
// Route::resource('register', UserRegisterController::class);

Route::resource('/dashboard',DashboardController::class)->except('edit', 'show', 'create','store','update','destroy');



Route::group(['prefix'=>'dashboard','middleware' =>['auth']],function(){
    Route::get('case/delete/{id}', [CaseRegistrationController::class, 'caseDelete'])->name('case.delete');
    Route::post('case/store-next-case',[NextCaseScheduleController::class,'nextCaseStore'])->name('nextcase_store');
    Route::post('case/update-next-case',[NextCaseScheduleController::class,'nextCaseUpdate'])->name('nextcase_update');
    Route::get('case/details/{id}',[NextCaseScheduleController::class,'details'])->name('case.details');
    Route::get('court/report/case-details/{id}',[NextCaseScheduleController::class,'courtReportCaseDetails'])->name('case.report.details');
    // Route::get('case/download/{id}',[NextCaseScheduleController::class,'caseDownload'])->name('case.download');
    Route::get('case/nextdate/{id}/edit',[NextCaseScheduleController::class,'nextdateEdit'])->name('nextdate.edit');
    Route::get('case/next-date/{id}',[CaseRegistrationController::class,'nextDate'])->name('case.next_date');
    Route::get('cort/report',[CaseRegistrationController::class,'cortReport'])->name('cort.report');
    Route::get('cort/report/pdf-download-court-report',[CaseRegistrationController::class,'pdf_court_report_download']);
    Route::get('case/create-case',[CaseRegistrationController::class,'createCase'])->name('case.create');
    Route::post('case/store',[CaseRegistrationController::class,'store'])->name('case.store');
    Route::get('case/edit/{id}',[CaseRegistrationController::class,'edit'])->name('case.edit');
    Route::put('case/update/{id}',[CaseRegistrationController::class,'update'])->name('case.update');
    Route::get('case',[CaseRegistrationController::class,'index'])->name('case.index');
    Route::get('case-list/{pages}',[CaseRegistrationController::class,'case_status_wise_list'])->name('case.case_status_wise_list');

    Route::get('/pending-cases/print', [CaseRegistrationController::class, 'downloadPendingCases'])->name('pendingCases.print');
    Route::get('/today-cases/print', [CaseRegistrationController::class, 'todayCases'])->name('todayCases.print');
    Route::get('pdf-client-case-list-excel-download',[CaseRegistrationController::class,'exportCases'])->name('client-case-list-excel.download');


    Route::get('archived-case-list',[CaseRegistrationController::class,'archivedCaseList'])->name('archived-case-list');
    Route::get('archived-case-list-pdf-download',[CaseRegistrationController::class,'archivedCaseListPdfDownload'])->name('archived-case-list-pdf');
    Route::get('archived-case-list-excel-download',[CaseRegistrationController::class,'archivedCaseListExcelDownload'])->name('archived-case-list-excel');


    Route::get('download-media/{id}/{suffix?}',[NextCaseScheduleController::class,'download_media'])->name('case.download_media');
    Route::get('fixed-for-step/',[NextCaseScheduleController::class,'fixedForStep'])->name('case.fixed-for-step');

    Route::get('/upcoming-cases/print', [NextCaseScheduleController::class, 'downloadUpcomingCases'])->name('upcomingCases.print');


    Route::get('cortajax/report',[DateRangeController::class,'cortReport'])->name('cortajax.report');

    Route::get('cortreportpdf/download/{id}',
        [DateRangeController::class,'cortPdfReportDownload']
    )->name('cortreportpdf.download');

    Route::get('clientreportpdf/download/{id}',
        [DateRangeController::class,'clientPdfReportDownload']
    )->name('clientreportpdf.download');

    Route::get('pdf-client-case-list-download',
        [DateRangeController::class,'pdf_client_case_list_download']
    )->name('client-case-list-pdf.download');

    Route::get('client/report/pdf-download-admin-client-report',
        [DateRangeController::class,'pdf_admin_client_report_download']
    )->name('pdf-download-admin-client-report.download');

    Route::get('client/report/case-filtering-report-download-pdf',
        [DateRangeController::class,'case_filtering_report_download_pdf']
    )->name('case-filtering-report-download-pdf');



    Route::resource('daterange', DateRangeController::class);

    Route::get('/logout', [LoginController::class, 'logout'])->name('user.logout');
    Route::get('user/details/{id}',[UserController::class,'details'])->name('user.details');
    Route::get('user/delete/{id}', [UserController::class, 'userDelete'])->name('user.delete');
    Route::get('user/profile', [UserController::class, 'userProfile'])->name('user.profile');
    Route::get('referenceuser/report',[UserController::class,'referenceUserReport'])->name('referenceuser.report');
    Route::get('user/profile-view', [UserController::class, 'userProfileView'])->name('user.profile-view');

    Route::resource('user', UserController::class);

    Route::get('advocate/delete/{id}', [AdvocateController::class, 'advocateDelete'])->name('advocate.delete');
    Route::get('advocate/details/{id}',[AdvocateController::class,'details'])->name('advocate.details');
    Route::get('client/report',[AdvocateController::class,'clientReport'])->name('client.report');
    Route::resource('advocate', AdvocateController::class);
    Route::get('clientajax/report',[AdvocateAjaxController::class,'clientReport'])->name('clientajax.report');
    Route::resource('advocateajax', AdvocateAjaxController::class);

    Route::get('secretary/delete/{id}', [SecretaryController::class, 'secretaryDelete'])->name('secretary.delete');
    Route::get('secretary/details/{id}',[SecretaryController::class,'details'])->name('secretary.details');
    Route::resource('secretary', SecretaryController::class);
    Route::resource('secretaryajax', SecretaryAjaxController::class);

    Route::get('active-advocate',[AdvocateController::class,'active_advocate']);
    Route::get('inactive-advocate',[AdvocateController::class,'inactive_advocate']);



    Route::get('userajax/details/{id}',[UserAjaxController::class,'details'])->name('userajax.details');
    Route::get('userajax/delete/{id}', [UserAjaxController::class, 'userDelete'])->name('userajax.delete');

    Route::get('referenceuserajax/report',[UserAjaxController::class,'referenceUserReport'])->name('referenceuserajax.report');

    Route::resource('userajax', UserAjaxController::class);

    Route::get('support-token-list',[SupportTokenController::class,'index'])->name('client.support-token');
    Route::get('support-token-detalis/{id}',[SupportTokenController::class,'details'])->name('client.support-token-details');

    Route::get(
      '/support-token-download-media/{id}/{suffix}', [SupportTokenController::class,'supportTokenDownloadMedia']
    )->name('support-token.download_media');

    Route::get('support-token-reply',[SupportTokenController::class,'replyToken'])->name('token.support-token-reply');

    Route::get('notice-board',[SupportTokenController::class,'noticeBoard'])->name('client.notice-board');

    Route::get('push-notification',[PushNotificationController::class,'index'])->name('admin.push-notification');
    Route::post('push-notification/send',[PushNotificationController::class,'send'])->name('admin.push-notification.send');


    Route::get('video-tutorials',[SupportTokenController::class,'videoTutorials'])->name('client.video-tutorials');
    Route::get('thana-list',[SupportTokenController::class,'thanaList'])->name('client.thana-list');


    Route::get('change/password',[ChangePasswordController::class,'index'])->name('change.password');
    Route::post('update/password',[ChangePasswordController::class,'passwordUpdate'])->name('update.password');

    Route::get('client-category',
        [CategoryController::class,'clientCategory']
    )->name('client.client-category');

    Route::get('case-category',
        [CategoryController::class,'caseCategory']
    )->name('case.case-category');

    Route::get('category',
        [CategoryController::class,'advCustomCaseCategory']
    )->name('case.adv-case-category');

    Route::get('status-setting',
        [CategoryController::class,'statusSetting']
    )->name('case.status-setting');

    Route::get('package',
        [PackageController::class,'clientPackage']
    )->name('case.package');

    Route::get('faq-support',
        [SupportTokenController::class,'faqSupport']
    )->name('case.faq-support');

    Route::get('terms-and-condition',
        [SupportTokenController::class,'termsCondition']
    )->name('case.terms-and-condition');

    Route::get('return-policy',
        [SupportTokenController::class,'returnPolicy']
    )->name('case.return-policy');

    Route::get('features',
        [SupportTokenController::class,'features']
    )->name('case.features');

    Route::get('crud-logs',
        [SupportTokenController::class,'crudLogDetails']
    )->name('crud-logs');

    Route::get('login-logs',
        [SupportTokenController::class,'LoginDetails']
    )->name('login-logs');


    Route::get('payment-report',
        [ReportController::class,'paymentReport']
    )->name('case.payment-report');



    Route::get('case-filter-report',[ReportController::class,'case_filter_report'])->name('case.case_filter_report');



    // Role & Permission
    Route::get('admin-user',[RolePermissionController::class,'index'])->name('role.index');
    Route::get('role-wise-permission/{id}',[RolePermissionController::class,'roleWisePermission'])->name('role.role-wise-permission');
    Route::get('roles',[RolePermissionController::class,'roleList'])->name('role.roles');
    Route::get('role-create',[RolePermissionController::class,'roleCreateForm'])->name('role.create');

    Route::get('role-edit/{id}',[RolePermissionController::class,'roleEditForm'])->name('role.edit');
    Route::get('permissions',[RolePermissionController::class,'permissionList'])->name('role.permissions');

    // Books
    Route::get('books',[BookController::class,'index'])->name('books.index');
    Route::get('create',[BookController::class,'create'])->name('books.create');
    Route::get('edit/{id}',[BookController::class,'edit'])->name('books.edit');
    Route::get('book-details/{id}',[BookController::class,'show'])->name('books.show');


    //Bkash Payment

    Route::get('/bkash/payment', [BkashTokenizePaymentController::class,'index']);
    Route::get('/bkash/create-payment', [BkashTokenizePaymentController::class,'createPayment'])->name('bkash-create-payment');
    Route::get('/bkash/subscriper-payment', [BkashTokenizePaymentController::class,'createSubscriberPayment'])->name('bkash-subscriber-payment');
    Route::get('/bkash/monthly-payment', [BkashTokenizePaymentController::class,'createMonthlyPayment'])->name('bkash-monthly-payment');
    Route::get('/bkash/yearly-payment', [BkashTokenizePaymentController::class,'createYearlyPayment'])->name('bkash-yearly-payment');
    Route::get('/bkash/callback', [BkashTokenizePaymentController::class,'callBack'])->name('bkash-callBack');


    //Route::get('/bkash/subscriber-callback', [BkashTokenizePaymentController::class,'callBackSubscriper'])->name('bkash-callBack');

    Route::get('get-thana/{id}',[CaseRegistrationController::class,'getThana'])->name('get-thana');
    Route::get('court-details/',[CaseRegistrationController::class,'courtDetails'])->name('court-details');

    Route::get(
        'modal/{name}',
        [ModalController::class,'get']
    )->name('modal-get');

    Route::post(
        'modal/{name}',
        [ModalController::class,'post']
    )->name('modal-post');

    Route::get(
        'sub-content/{name}',
        [SubContentController::class, 'get']
    )->name('sub-content');
});

Route::get('forget-password',[ChangePasswordController::class,'forgetPassword'])->name('forget.password');
Route::post('forgetpassword-sendlink',[ChangePasswordController::class,'forgetPasswordSendLink'])->name('forgetpassword.sendlink');
Route::get('reset-password/{reset_code}',[ChangePasswordController::class,'resetPasswordView'])->name('password.reset.view');
Route::post('update/reset-password',[ChangePasswordController::class,'resetPassword'])->name('update.resetpassword');


Route::get('send-pre-sms',[CronEveryDayController::class,'index'])->name('cron.perday');
Route::post('send-sms',[CronEveryDayController::class,'cronGenerate'])->name('send.sms');

// Cron Jobs
Route::group([
	'middleware'=>['check.cron-job-token'],
	//'namespace'=>'Applicant',
	'prefix'=>'cron-job',
	'as'=>'cron-job.'
], function(){

	Route::get(
        'case-next-date-reminder',
        [CronJobController::class, 'case_next_date_reminder']
    )->name('cron-job.case-next-date-reminder');

});

Route::group([
	'middleware'=>['package.monthly-cron-job-token'],
	'prefix'=>'monthly-cron-job',
	'as'=>'monthly-cron-job.'
], function(){

	Route::get(
        'premium-package-monthly-payment-reminder',
        [CronJobController::class, 'monthlyPaymentReminders']
    )->name('monthly-cron-job.premium-package-monthly-payment-reminder');

});


Route::group([
	'middleware'=>['subscription.annual-cron-job-token'],
	'prefix'=>'annual-cron-job',
	'as'=>'annual-cron-job.'
], function(){

	Route::get(
        'annual-subscription-reminder',
        [CronJobController::class, 'annualSubscriptionReminders']
    )->name('annual-cron-job.annual-subscription-reminder');

});









