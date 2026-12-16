<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\AjaxController;
use App\Http\Controllers\Api\V1\ApiDownloadController;
use App\Http\Controllers\Api\V1\BkashPaymentController;
use App\Http\Controllers\Api\V1\FcmController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::group(['prefix'=>'auth','as'=>'auth.'], function(){
    Route::post('login', [AuthController::class, 'login']);
    Route::post('/email-validation-otp',[AuthController::class, 'email_validation_otp']);
    Route::post('/verify_email_otp', [AuthController::class, 'verify_email_otp']);
    Route::post('/forgot-password', [AuthController::class, 'forgot_password']);
    Route::post('/reset-password', [AuthController::class, 'reset_password']);
    Route::post('logout', [AuthController::class, 'logout']);
    // Route::get('delete-user-data', [AuthController::class, 'delete_user_data']);
    Route::post('sign_up', [AuthController::class, 'sign_up']);
    Route::get('package-list', [AuthController::class, 'get_package_list']);
    Route::get('terms-and-condition', [AuthController::class, 'terms_and_condition']);
    Route::get('get_districts', [AuthController::class, 'get_districts']);

    Route::get('force_update', [AuthController::class, 'force_update']);

    Route::post('sp_login_v2', [AuthController::class, 'sp_login_v2']);
});

// Route::middleware('auth:sanctum')->group(function () {
//   Route::get(
//     'ajax/{name}', [AjaxController::class,'get']
//   )->name('ajax-get');

//   Route::post(
//     'ajax/{name}', [AjaxController::class,'post']
//   )->name('ajax-post');
// });


Route::group([
    'middleware'=>'custom_token'
  ], function(){

    Route::get(
      'ajax/{name}', [AjaxController::class,'get']
    )->name('ajax-get');

    Route::post(
      'ajax/{name}', [AjaxController::class,'post']
    )->name('ajax-post');

    Route::get(
      '/case-list-download', [ApiDownloadController::class,'caseListDownload']
    )->name('case-list.download');

    Route::get(
      '/case-list-download-excel', [ApiDownloadController::class,'caseListDownloadExcel']
    )->name('excel-case-list.download');

    Route::get(
      '/case-details-download/{id}', [ApiDownloadController::class,'caseDetailsDownload']
    )->name('case-details-download.download');


    Route::get(
      '/api-archived-case-list-download', [ApiDownloadController::class,'archivedCaseListDownload']
    )->name('api-archived-case-list.download');

    Route::get(
      '/api-archived-case-list-download-excel', [ApiDownloadController::class,'archivedCaseListDownloadExcel']
    )->name('api-archived-excel-case-list.download');

    Route::get(
      '/today-case-list-download', [ApiDownloadController::class,'todayCaseListDownload']
    )->name('today-case-list.download');

    Route::get(
      '/upcoming-case-list-download', [ApiDownloadController::class,'upcomingCaseDownload']
    )->name('upcoming-case-list.download');

    Route::get(
      '/pending-next-case-list-download', [ApiDownloadController::class,'pendingNextCaseDownload']
    )->name('pending-next-case-list.download');


    Route::get(
      '/next-case-download-media/{id}/{suffix?}', [ApiDownloadController::class,'apiNextCaseDownloadMedia']
    )->name('next-case.download_media');

    Route::get(
      '/court-report-download', [ApiDownloadController::class,'courtReportDownload']
    )->name('court-report-download.download');

    Route::get(
      '/case-filtering-report-download', [ApiDownloadController::class,'caseFilteringReportDownload']
    )->name('case-filtering-report.download');


    Route::get(
      'support-token-download-media/{id}/{suffix?}', [ApiDownloadController::class,'apiSupportTokenDownloadMedia']
    )->name('api-support-token.download_media');

    Route::get(
      'support-token-comment-download-media/{id}/{suffix?}', [ApiDownloadController::class,'apiSupportTokenCommentDownloadMedia']
    )->name('api-support-comment-token.download_media');





    // ------------------ Firebase Cloud Messaging (fresh setup per firebase/ docs) ------------------
    Route::post('/save_fcm_token',   [FcmController::class, 'save_fcm_token'])->name('fcm.save_token');
    Route::post('/remove_fcm_token', [FcmController::class, 'remove_fcm_token'])->name('fcm.remove_token');
    Route::post('/admin/send_notification', [FcmController::class, 'sendNotification'])->name('fcm.admin.send_notification');

    Route::get('/bkash/payment', [BkashPaymentController::class,'index']);
    Route::get('/bkash/create-payment', [BkashPaymentController::class,'createPayment'])->name('bkash-create-payment');
    Route::get('/bkash/subscriber-payment', [BkashPaymentController::class,'createSubscriberPayment'])->name('bkash-subscriber-payment');
    Route::get('/bkash/monthly-payment', [BkashPaymentController::class,'createMonthlyPayment'])->name('bkash-monthly-payment');
    Route::get('/bkash/yearly-payment', [BkashPaymentController::class,'createYearlyPayment'])->name('bkash-yearly-payment');
    Route::get('/bkash/callback', [BkashPaymentController::class,'callBack'])->name('bkash-callBack');



  });
