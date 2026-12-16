<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\ApiTokenManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Traits\fileUploadTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Models\CaseCategory;
use App\Models\StatusSetting;
use App\Models\CaseRegistration;
use App\Models\CaseNextSchedule;
use App\Models\User;
use App\Models\FaqSupport;
use App\Models\Package;
use App\Models\UserWisePackage;
use App\Models\Payment;
use App\Models\SupportToken;
use App\Models\District;
use App\Models\Thana;
use App\Models\CourtDetail;
use App\Models\FixedForStep;
use App\Models\NoticeBoard;
use App\Models\VideoTutorial;
use App\Models\TermsCondition;
use App\Models\ReturnPolicy;
use App\Models\Feature;
use App\Models\SupportTokenComment;
use App\Models\Note;
use App\Models\Book;
use App\Models\UserFeedback;
use Illuminate\Validation\Rule;
use App\Rules\EnglishOnly;
use App\Rules\UniqueCaseNumber;
use App\Rules\UniqueGrCaseNumber;
use App\Models\EmailValidationOtp;
use App\Models\ClientCategory;
use App\Models\CrudLog;
use App\Models\LoginLog;
use App\Models\SupportTokenReply;



class AjaxController extends Controller{

	public function get(Request $request, $name){

    	$atm = ApiTokenManager::init();
		$auth_user = $atm->user();

		$dName   = $atm->deviceName;
		$dPlatform = $atm->platform;
		$dIp   = $atm->deviceIP;

    	$carbon = new Carbon;

        if($name=='get_categories'){

            $admin_categories_id =CaseCategory::where(
                'status',1
            )->whereNull('user_id')->pluck('id')->toArray();

            $custom_categories_id =CaseCategory::where(
                    'status',1
                )->where(
                    'user_id',$auth_user->id
                )->pluck('id')->toArray();

            $all_categories_id = array_merge($admin_categories_id,$custom_categories_id);

            $categories = CaseCategory::where(
                'status',1
            )->whereIn(
                'id',$all_categories_id
            )->orderBy(
                'case_category','ASC'
            )->select('id','case_category')->get();

            return response([
                'msg'=>'Category list',
                'status'=> true,
                'data'=>$categories
            ]);

        }elseif($name=="get_status_list"){

            $statuses = StatusSetting::where(
                'status',1
            )->select(
                'id','name'
            )->orderBy('name','ASC')->get();

            return response([
                'msg'=>'Status list',
                'status'=> true,
                'data'=>$statuses
            ]);
        }elseif($name=="case_list"){

            try{
                // ---- Original code (kept for reference) ----
                // $page = $request->page;
                $statusTab = $request->page;

                $statusMapping = [
                    'judgement' => 7,
                    'pending' => 1,
                    'stay' => 2,
                    'injunction' => 3,
                    'compromise' => 6,
                    'status-quo' => 4,
                    'dismissed' => 5,
                ];



                $case_list = CaseRegistration::where(
                    'user_id',$auth_user->id
                )->whereNotIn('status', [5, 6, 7])
                ->orderBy('id','ASC');

                if (array_key_exists($statusTab, $statusMapping)) {
                    $case_list->where('status', $statusMapping[$statusTab]);
                }

                if($request->search_text){
                    $text = $request->search_text;
                     $case_list->where(function($query) use ($text) {
                        $query->where('case_number', $text)
                            ->orWhere('client_name', 'like', '%' . $text . '%')
                            ->orWhere('mobile_no', $text);
                            //->orWhere('cort_name', 'like', '%' . $text . '%');
                    });
                }

                if($request->category_id){
                    $case_list->where('category_id', $request->category_id);
                }

                if($request->status_id){
                    $case_list->where('status', $request->status_id);
                }

                if($request->from && $request->to){
                    $from = date('Y-m-d', strtotime($request->from));
                    $to = date('Y-m-d', strtotime($request->to));
                    $case_list->whereDate('next_date','>=',$from)->whereDate('next_date','<=', $to);
                }

                // ---- Original code (kept for reference) ----
                // $case_list = $case_list->with(['category','status_name'])->paginate(10);
                $case_list = $case_list->with(['category','status_name'])->paginate(10)->appends($request->query());

                $pdfDownloadLink = route('case-list.download') . '?' . http_build_query($request->query());
                $excelDownloadLink = route('excel-case-list.download') . '?' . http_build_query($request->query());

                $case_data = $case_list->map(function($row){

                    $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'=>$row->id,
                        'district'=>$row->district ? $row->district->name : '',
                        'thana'=>$row->thana ? $row->thana->name : '',
                        'category'=>$row->category ? $row->category->case_category : 'No Category',
                        'category_id'=>$row->category_id,
                        'gr_case_no'=>$row->gr_case_no,
                        'case_number'=>$row->case_number,
                        'case_date'=>$row->case_date,
                        'client_name'=>$row->client_name,
                        'other_side'=>$row->other_side,
                        'court_id'=>$row->court_id,
                        'court_name'=>optional($row->court)->court_name,
                        'mobile_no'=>$row->mobile_no,
                        'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                        'status_name'=>$row->status_name ? $row->status_name->name : 'No Status',
                        // 'case_rejon'=>$nextDateCase ? $nextDateCase->case_rejon : '',
                        'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                        'status'=>$row->status,
                        'sms_status'=>$row->sms_status,
                        'case_details_pdf_dowload_link'=> route('case-details-download.download', ['id' => $row->id]),
                        'remarks'=>$row->remarks,
                    ];
                });


                $caseCount = CaseRegistration::where('user_id', $auth_user->id)->whereNotIn('status', [5, 6, 7])->count();

                $packages = Package::orderBy('case_limit', 'asc')->get();


                $userPackage = UserWisePackage::where('user_id',$auth_user->id)
                    ->where('package_status','active')
                    ->first();

                if ($userPackage) {
                    $packageName = $userPackage->package_id == 1
                        ? 'Basic' : 'Premium (' .optional($userPackage->user_package_name)->name . ')';

                    $packageLimit = $userPackage->package_id == 1
                        ? 3 : optional($userPackage->user_package_name)->case_limit;

                }else{
                    $packageName ='Basic';
                    $packageLimit = 3;
                }


                return response([
                    'msg'=>'Case list',
                    'status'=> true,
                    'data'=> $case_data,
                    'pagination' => [
                        'total' => $case_list->total(),
                        'per_page' => $case_list->perPage(),
                        'current_page' => $case_list->currentPage(),
                        'last_page' => $case_list->lastPage(),
                        'next_page_url' => $case_list->nextPageUrl(),
                        'prev_page_url' => $case_list->previousPageUrl(),
                    ],

                    'package_name' =>$packageName,
                    'package_limit' =>$packageLimit,
                    'case_count' =>$caseCount,
                    'new_subscriber_status' => $auth_user->new_subscriber_status,
                    'monthly_payment_status' =>$auth_user->monthly_payment_status,
                    'yearly_payment_status' => $auth_user->yearly_payment_status,
                    'current_user_pkg_id' => $auth_user->current_user_pkg_id,
                    'now_day_count' => now()->day,
                    'pdf_download_link' => $pdfDownloadLink,
                    'excel_download_link' => $excelDownloadLink,
                ]);

            }catch(\Exception $e){
                info($e->getMessage());
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="edit_case"){

            $edit_case = CaseRegistration::with('category')->find($request->edit_id);

            return response([
                'msg'=>'Edit Case list',
                'status'=> true,
                'data'=>$edit_case
            ]);
        }elseif($name=="edit_next_date_case"){


            try {
                // Fetch the case next schedule
                $editNextDateCase = CaseNextSchedule::findOrFail($request->next_id);
                // Return the response
                return response([
                    'msg'=>'Edit Next Date Case',
                    'status'=> true,
                    'data'=>$editNextDateCase
                ]);

            } catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="next_date_case_details"){

            try{

                // ---- Original code (kept for reference) ----
                // $case = CaseRegistration::findOrFail($request->case_id);
                //
                // $nextDateCases = CaseNextSchedule::with('status_name','caseDocument','fixed_step')->where(
                //     'case_registration_id',$request->case_id
                // )->paginate(10);
                //
                // $lastNextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $case->id)
                //         ->orderByDesc('next_date')
                //         ->first();
                //
                // $totalPayment = $nextDateCases->sum('payment');

                $caseQuery = CaseRegistration::query();

                // Clients (user_type 1) may only view their own cases; admins can view any.
                if ((int) $auth_user->user_type === 1) {
                    $caseQuery->where('user_id', $auth_user->id);
                }

                $case = $caseQuery->findOrFail($request->case_id);

                $nextDateCases = CaseNextSchedule::with('status_name','caseDocument','fixed_step')->where(
                    'case_registration_id',$case->id
                )->paginate(10)->appends('case_id', $case->id);

                $lastNextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $case->id)
                        ->orderByDesc('next_date')
                        ->first();

                // Sum across ALL next-date records for the case, not just the current page.
                $totalPayment = CaseNextSchedule::where('case_registration_id', $case->id)->sum('payment');

                $caseDetails =[
                    'id'=>$case->id,
                    'case_number'=>$case->case_number,
                    'case_date'=>$case->case_date,
                    'client_name'=>$case->client_name,
                    'other_side'=>$case->other_side,
                    'cort_name'=>$case->court ? $case->court->court_name : '',
                    'mobile_no'=>$case->mobile_no,
                    'next_date'=>$case->next_date ? date('d-m-Y', strtotime($case->next_date)) : '',
                    'payment'=>$case->payment,
                    'category'=>$case->category ? $case->category->case_category : 'No Category',
                    'gr_case_no'=>$case->gr_case_no,
                    'district_id'=>$case->district_id,
                    'district'=>$case->district ? $case->district->name : '',
                    'thana_id'=>$case->thana_id,
                    'thana'=>$case->thana ? $case->thana->name : '',
                    'status_name'=>$case->status_name ? $case->status_name->name : 'No Status',
                    // 'case_rejon'=>$lastNextDateCase ? $lastNextDateCase->case_rejon : '',
                    'fixed_for' => optional(optional($lastNextDateCase)->fixed_step)->fixed_for ?? '',
                    'remarks'=>$case->remarks,
                    'next_dates' => $nextDateCases->map(function ($nextDateCase) {
                        return [
                            'id' => $nextDateCase->id,
                            'next_date' => $nextDateCase->next_date ? date('d-m-Y', strtotime($nextDateCase->next_date)) : '',
                            // 'case_rejon' => $nextDateCase->case_rejon,
                            'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                            'remarks' => $nextDateCase->remark,
                            'payment' => $nextDateCase->payment ? $nextDateCase->payment : 0,
                            'file_extention'=>$nextDateCase->caseDocument->extension ?? '',
                            // 'download_url'=>$nextDateCase->document_id
                            // ? route('next-case.download_media', ['id' => $nextDateCase->document_id, 'suffix' => ''], true)
                            // : null,
                            'download_url'=>$nextDateCase->document_id ? tmp_media_file($nextDateCase->document_id) : null,
                            'status_name'=>$nextDateCase->status_name ? $nextDateCase->status_name->name : "",
                        ];
                    }),
                     'total_payment' => $case->payment + $totalPayment,
                    // 'total_payment' => $totalPayment,
                    'pagination' => [
                        'total' => $nextDateCases->total(),
                        'per_page' => $nextDateCases->perPage(),
                        'current_page' => $nextDateCases->currentPage(),
                        'last_page' => $nextDateCases->lastPage(),
                        'next_page_url' => $nextDateCases->nextPageUrl(),
                        'prev_page_url' => $nextDateCases->previousPageUrl(),
                    ],
                ];


                return response([
                    'msg' => 'Case Details',
                    'status'=> true,
                    'data'=>$caseDetails

                ]);

            } catch (\Exception $e) {
                // Handle the exception
                info($e->getMessage());
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }

        }elseif($name=="case_status_wise_list"){
        }elseif($name=="get_court_list"){

            try{

                $courtList = CourtDetail::where('user_id', $auth_user->id)
                ->where('status', 1)
                ->select('id','court_name')
                ->orderBy('court_name','ASC')
                ->get();

                return response([
                    'msg' => 'Court List',
                    'status'=> true,
                    'data'=>$courtList

                ]);

            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="court_report"){

            try {
                // Initialize a flag to check if any filters are applied
                $filtersApplied = false;

                $caseReportQuery = CaseRegistration::with(['category','status_name','court'])
                ->where('user_id', $auth_user->id)
                ->latest();

                if ($request->filled('court_id')) {
                    $caseReportQuery->where('court_id', $request->court_id);
                    $filtersApplied = true;
                }
                if ($request->filled('category_id')) {
                    $caseReportQuery->where('category_id', $request->category_id);
                    $filtersApplied = true;
                }
                if ($request->filled('status_id') && $request->status_id != 0) {
                    $caseReportQuery->where('status', $request->status_id);
                    $filtersApplied = true;
                }

                // Check if any filters are applied
                if (!$filtersApplied) {
                    return response()->json([
                        'msg' => 'No filters applied',
                        'status' => false,
                        'data' => [],
                        'pdf_download_link' => null
                    ]);
                }

                // Execute the query to get the case reports
                // ---- Original code (kept for reference) ----
                // $caseReports = $caseReportQuery->paginate(10);
                //
                // $pdfDownloadLink = route('court-report-download.download', $queryParams);

                // appends() keeps the filter params in the next/prev page URLs
                $caseReports = $caseReportQuery->paginate(10)->appends($request->query());

                $queryParams = http_build_query([
                    'court_id' => $request->court_id,
                    'category_id' => $request->category_id,
                    'status_id' => $request->status_id
                ]);

                // route() expects an array; append the query string to the URL instead
                $pdfDownloadLink = route('court-report-download.download') . '?' . $queryParams;

                $responseData = $caseReports->map(function ($report) {

                    $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $report->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'          => $report->id,
                        'cort_name'   => $report->court ? $report->court->court_name : null,
                        'district'    =>$report->district ? $report->district->name : '',
                        'thana'       =>$report->thana ? $report->thana->name : '',
                        'category'    => $report->category->case_category ?? null,
                        'category_id' => $report->category_id,
                        'gr_case_no'  => $report->gr_case_no,
                        'case_number' => $report->case_number,
                        'case_date'   => $report->case_date,
                        'client_name' => $report->client_name,
                        'other_side'  => $report->other_side,
                        'mobile_no'   => $report->mobile_no,
                        'next_date'   => $report->next_date ? date('d-m-Y', strtotime($report->next_date)) : '',
                        'status'      => $report->status_name->name ?? null,
                        'fixed_for'   => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                    ];
                });

                return response([
                    'msg' => 'Court Report List',
                    'status' => true,
                    'data' =>$responseData,
                    'pagination' => [
                        'total' => $caseReports->total(),
                        'per_page' => $caseReports->perPage(),
                        'current_page' => $caseReports->currentPage(),
                        'last_page' => $caseReports->lastPage(),
                        'next_page_url' => $caseReports->nextPageUrl(),
                        'prev_page_url' => $caseReports->previousPageUrl()
                    ],
                    'pdf_download_link' => $pdfDownloadLink
                ]);
            } catch (\Exception $e) {
                // Log the exception for debugging
                \Log::error('Error fetching court list: ' . $e->getMessage());

                return response([
                    'msg' => 'Something went wrong',
                    'status' => false,
                    'pdf_download_link' => null
                ]);
            }
        }elseif($name=="case_category_list"){
            try{

                $query = CaseCategory::orderBy('case_category', 'ASC');

                if ($auth_user->user_type == 1) {
                    $query->where('user_id', $auth_user->id);
                }

                $caseCategoryQuery = $query->get();

                return response([
                    'msg' => 'Case Category List',
                    'status'=> true,
                    'data'=>$caseCategoryQuery

                ]);

            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="edit_case_category"){

            try{

                \DB::beginTransaction();

                $caseCategoryData = CaseCategory::findOrFail($request->edit_id);

                \DB::commit();

                return response([
                    'msg'=>"Case category edit list",
                    'status'=> true,
                    'data'=>$caseCategoryData
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="get_dashboard_data"){

            try{
                // $caseCounts = CaseRegistration::selectRaw('
                //     COUNT(*) as total_case,
                //     COUNT(CASE WHEN status = 1 THEN 1 END) as total_pending_case,
                //     COUNT(CASE WHEN status = 2 THEN 1 END) as total_stay,
                //     COUNT(CASE WHEN status = 3 THEN 1 END) as total_injunction,
                //     COUNT(CASE WHEN status = 4 THEN 1 END) as total_status_quo,
                //     COUNT(CASE WHEN status = 5 THEN 1 END) as total_dismissed,
                //     COUNT(CASE WHEN status = 6 THEN 1 END) as total_compromise,
                //     COUNT(CASE WHEN status = 7 THEN 1 END) as total_judgment
                // ')
                // ->where('user_id', $auth_user->id)
                // ->first();

                $caseCounts = CaseRegistration::selectRaw('
                    COUNT(*) as total_case,
                    COUNT(CASE WHEN status = 1 THEN 1 END) as total_pending_case,
                    COUNT(CASE WHEN status = 2 THEN 1 END) as total_stay,
                    COUNT(CASE WHEN status = 3 THEN 1 END) as total_injunction,
                    COUNT(CASE WHEN status = 4 THEN 1 END) as total_status_quo,
                    COUNT(CASE WHEN status = 5 THEN 1 END) as total_dismissed,
                    COUNT(CASE WHEN status = 6 THEN 1 END) as total_compromise,
                    COUNT(CASE WHEN status = 7 THEN 1 END) as total_judgment,
                    COUNT(CASE WHEN status NOT IN (5,6,7) THEN 1 END) as total_active_case,
                    COUNT(CASE WHEN status IN (5,6,7) THEN 1 END) as total_archive_case
                ')
                ->where('user_id', $auth_user->id)
                ->first();


                return response()->json([
                    'msg' => 'Dashboard List',
                    'status' => true,
                    'data' => $caseCounts,
                ]);

            }catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="edit_user_profile"){

            try{

                \DB::beginTransaction();

                $userData = User::select('id','title','name', 'email', 'phone', 'address','media_img_id', 'licence_no','district_id')
                    ->findOrFail($auth_user->id);

                \DB::commit();

                return response([
                    'msg'=>"User profile data",
                    'status'=> true,
                    'data'   => [
                        'id'      => $userData->id,
                        'title'    => $userData->title,
                        'name'    => $userData->name,
                        'email'   => $userData->email,
                        'phone'   => $userData->phone,
                        'licence_no'   => $userData->licence_no,
                        'district_id'   => $userData->district_id,
                        'user_image' =>tmp_media_file($userData->media_img_id),
                        'address' => $userData->address,
                    ]
                ]);

            }catch (\Exception $e){

                \DB::rollBack();
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="faq_support"){
            try{

                \DB::beginTransaction();

                $faq_support = FaqSupport::first();
                if (!$faq_support || !$faq_support->faq_file) {
                    throw new \Exception("FAQ support file not found");
                }

                \DB::commit();

                return response([
                    'msg'=>"FAQ & Support data",
                    'status'=> true,
                    'data'   =>[
                        'faq_file'=>asset('faq_support/' .$faq_support->faq_file)
                    ]
                ]);

            }catch(\Exception $e){
                \DB::rollBack();
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="dashboard_status_wise_case_list"){

            try{
                // ---- Original code (kept for reference) ----
                // $page = $request->page;
                $statusTab = $request->page;

                $statusMapping = [
                    'judgement' => 7,
                    'pending' => 1,
                    'stay' => 2,
                    'injunction' => 3,
                    'compromise' => 6,
                    'status-quo' => 4,
                    'dismissed' => 5,
                ];

                $case_list = CaseRegistration::where(
                    'user_id',$auth_user->id
                )
                ->latest()
                ->orderBy('id','ASC');

                if (array_key_exists($statusTab, $statusMapping)) {
                    $case_list->where('status', $statusMapping[$statusTab]);
                }

                if($request->search_text){
                    $text = $request->search_text;
                    $case_list->where(function($q) use($text){
                        $q->where('case_number','like','%'. $text .'%');
                        $q->orWhere('client_name','like','%'. $text .'%');
                        $q->orWhere('mobile_no','like','%'. $text .'%');
                        $q->orWhere('cort_name','like','%'. $text .'%');
                    });
                }

                if($request->category_id){
                    $case_list->where('category_id', $request->category_id);
                }

                if($request->status_id){
                    $case_list->where('status', $request->status_id);
                }

                if($request->from && $request->to){
                    $from = date('Y-m-d', strtotime($request->from));
                    $to = date('Y-m-d', strtotime($request->to));
                    $case_list->whereDate('next_date','>=',$from)->whereDate('next_date','<=', $to);
                }

                // ---- Original code (kept for reference) ----
                // $case_list = $case_list->with(['category','status_name'])->paginate(10);
                $case_list = $case_list->with(['category','status_name'])->paginate(10)->appends($request->query());

                $pdfDownloadLink = route('client-case-list-pdf.download') . '?' . http_build_query($request->query());

                $case_data = $case_list->map(function($row){
                    $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                        ->orderByDesc('next_date')
                        ->first();
                    return [
                        'id'=>$row->id,
                        'category'=>$row->category ? $row->category->case_category : 'No Category',
                        'category_id'=>$row->category_id,
                        'case_number'=>$row->case_number,
                        'case_date'=>$row->case_date,
                        'client_name'=>$row->client_name,
                        'other_side'=>$row->other_side,
                        'cort_name'=>$row->cort_name,
                        'mobile_no'=>$row->mobile_no,
                        'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                        // 'case_rejon'=>$nextDateCase ? $nextDateCase->case_rejon : '',
                        'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                        'status_name'=>$row->status_name ? $row->status_name->name : 'No Status',
                        'status'=>$row->status,
                        // 'case_details_pdf_dowload_link'=> route('clientreportpdf.download', ['id' => $row->id]),
                        'case_details_pdf_dowload_link'=> route('case-details-download.download', ['id' => $row->id]),
                    ];
                });


                return response([
                    'msg'=>'Case list',
                    'status'=> true,
                    'data'=> $case_data,
                    'pagination' => [
                        'total' => $case_list->total(),
                        'per_page' => $case_list->perPage(),
                        'current_page' => $case_list->currentPage(),
                        'last_page' => $case_list->lastPage(),
                        'next_page_url' => $case_list->nextPageUrl(),
                        'prev_page_url' => $case_list->previousPageUrl(),
                    ],

                    'pdf_download_link' => $pdfDownloadLink,
                ]);


            }catch(\Exception $e){
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="all_package_list"){
            try{

                $package = Package::where('status', 1)
                    ->orderBy('case_limit', 'asc')
                    ->get();

                $packageList = $package->map(function($item) {

                    if($item->id == 1){
                        if(empty($auth_user->current_payment_id)){
                            $packageName = 'Standard';
                        }else{
                            $packageName = 'Standard';
                        }
                    }else{
                        $packageName = 'Premium';
                    }



                    $caseLimit = $item->case_limit;

                    if ($item->id == 1) {
                        $packageLimit = 'Unlimited';

                    }elseif($item->id != 1 ) {
                        if ($caseLimit >= 100000) {
                            $packageLimit = 'Unlimited';
                        } else {
                            $packageLimit = $caseLimit;
                        }
                    }

                    $metaItem = $item->name;

                    if (stripos($packageName, 'Standard') !== false) {
                        $pkgDetails = '
                            <!DOCTYPE html>
                            <html lang="en">
                                <head>
                                    <meta charset="UTF-8">
                                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                    <title>Package Details</title>
                                </head>
                                <body>
                                    <div style="line-height:1.7; font-size:15px;">
                                        <h5>🟡 <strong>Standard Package</strong></h5>
                                        <p>This package includes all essential tools for managing your cases efficiently, but without automated SMS service.</p>
                                        <ul style="margin-left:15px;">
                                            <li>✅ <strong>Case Limit:</strong> ' . $packageLimit . ' cases</li>
                                            <li>✳️ <strong>Next Case Client SMS:</strong> <span style="color:red;">OFF</span></li>
                                            <li>✳️ <strong>Monthly Package SMS:</strong> <span style="color:red;">OFF</span></li>
                                            <li>✳️ <strong>Casual Monthly Payment:</strong> Manual payment every month ' . $item->price .' TK</li>
                                            <li>⚠️ <strong>Service Suspension Policy:</strong> If monthly payment is not completed between <strong>1–5 dates</strong>,
                                                your <span style="color:red;">Case Entry</span> and <span style="color:red;">Next Date Entry</span> features will be temporarily <strong>disabled</strong> until payment is made.</li>
                                        </ul>
                                        <p>💡 <em>Best for users who want a simple, low-cost solution to manage basic case records without automated SMS notifications.</em></p>
                                    </div>
                                </body>
                            </html>
                        ';

                    } elseif (stripos($packageName, 'Premium') !== false) {
                        $pkgDetails = '
                        <!DOCTYPE html>
                            <html lang="en">
                                <head>
                                    <meta charset="UTF-8">
                                    <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                    <title>Package Details</title>
                                </head>
                                <body>
                                    <div style="line-height:1.7; font-size:15px;">
                                        <h5>🟢 <strong>Premium Package</strong></h5>
                                        <p>This complete professional plan is designed for advocates and law firms needing automation, SMS alerts, and advanced communication tools.</p>
                                        <ul style="margin-left:15px;">
                                            <li>✅ <strong>Case Limit:</strong> ' . $packageLimit . ' cases</li>
                                            <li>✅ <strong>Payment Amount: </strong> ' . $item->price  . ' TK</li>
                                            <li>✅ <strong>Client SMS:</strong> <span style="color:green;">ON</span> | OFF option available</li>
                                            <li>✅ <strong>Next Date SMS Alert:</strong> Automatically notifies clients before their next hearing date</li>
                                            <li>✅ <strong>Monthly Payment Alert:</strong> Automated SMS reminders for clients</li>
                                            <li>✅ <strong>Package-wise Payment System:</strong> Upgrade or renew easily when case limit is reached</li>
                                            <li>⚠️ <strong>Service Suspension Policy:</strong> If monthly payment is not made between <strong>1–5 dates</strong>,
                                                <span style="color:red;">Next Date </span> and <span style="color:red;">New Case Entry</span> services will be temporarily <strong>paused</strong> until payment confirmation.</li>
                                        </ul>
                                        <p>💼 <em>Recommended for professionals who value automation, time-saving, and seamless communication with clients.</em></p>
                                    </div>
                                </body>
                            </html>
                        ';
                    }

                    return [
                        'id'          => $item->id,
                        'name'        => $packageName,
                        'case_limit'  => $packageLimit,
                        'price'       => $item->price,
                        'meta_item'   => $metaItem,
                        'pkg_details' => $pkgDetails,
                    ];
                });

                return response([
                    'msg'    => 'Package List',
                    'status' => true,
                    'data'   => $packageList
                ]);


            }
            catch (\Exception $e) {
                info($e->getMessage());
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=='user_profile_picture'){
            try{
                $user_profile_photo = tmp_media_file($auth_user->media_img_id);
                return response([
                    'msg' => 'User photo',
                    'status'=> true,
                    'data'=>['user_profile_photo'=>$user_profile_photo]
                ]);

            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="all_package_information"){
            try{
                $caseCount = CaseRegistration::where('user_id', $auth_user->id)->whereNotIn('status', [5, 6, 7])->count();

                $userPackage = UserWisePackage::where('user_id',$auth_user->id)
                        ->where('package_status','active')
                        ->first();

                if ($userPackage) {

                    if($userPackage->package_id == 1 ){
                        if(empty($auth_user->current_payment_id)){
                            $packageName = 'Free Trial';
                        }else{
                            $packageName = 'Standard';
                        }
                    }else{
                        $packageName = 'Premium (' .optional($userPackage->user_package_name)->name . ')';
                    }
                    //$packageName = $userPackage->package_id == 1
                        //? 'Basic' : 'Premium (' .optional($userPackage->user_package_name)->name . ')';

                    // $packageLimit = $userPackage->package_id == 1
                    //     ? 3 : optional($userPackage->user_package_name)->case_limit;

                    // if ($userPackage->package_id == 1) {
                    //     $packageLimit = 3;
                    // } else {
                    //     $caseLimit = optional($userPackage->user_package_name)->case_limit;
                    //     if ($caseLimit >= 100000) {
                    //         $packageLimit = 'Unlimited';
                    //     } else {
                    //         $packageLimit = $caseLimit;
                    //     }
                    // }

                    if ($userPackage->package_id == 1 && empty($auth_user->current_payment_id)) {
                        $packageLimit = 3;
                    }elseif($userPackage->package_id == 1 && !empty($auth_user->current_payment_id)){
                        $packageLimit = 'Unlimited';
                    }elseif($userPackage->package_id != 1) {
                        $caseLimit = optional($userPackage->user_package_name)->case_limit;
                        if ($caseLimit >= 100000) {
                            $packageLimit = 'Unlimited';
                        } else {
                            $packageLimit = $caseLimit;
                        }
                    }

                    $price = optional($userPackage->user_package_name)->price;

                }else{
                    $packageName ='Free Trial';
                    $packageLimit = 3;
                    $price = 0;
                }

                $current_package = [
                    'total_case' =>$caseCount,
                    'package_name' =>$packageName,
                    'package_limit' =>$packageLimit,
                    'package_amount' =>$price,
                    'current_pkg_id' =>$auth_user->current_user_pkg_id,
                ];


                $monthly_package = [
                    'monthly_package_name' =>$packageName,
                    'monthly_package_amount' =>$price,
                    'monthly_payment_status' =>$auth_user->monthly_payment_status,
                    'banner_status' =>$auth_user->banner_status,
                ];

                $new_subscriber = [
                    'new_subscriber_amount' =>1000,
                    'new_subscriber_status' => $auth_user->new_subscriber_status,
                    'new_subscription_date' => $auth_user->new_subscription_date,
                ];

                $today = \Carbon\Carbon::today();

                $user = User::where('id', $auth_user->id)
                    ->where('user_type', 1)
                    ->where('status', 1)
                    ->where('new_subscriber_status', 1)
                    ->first();


                $yearly_subscriber = null;

                if ($user) {

                    $paymentDate = \Carbon\Carbon::parse($user->yearly_payment_date);

                    $warningStart = $paymentDate->copy()->subDays(5);

                    $last_five_days_warning = $today->between($warningStart, $paymentDate);

                    $yearly_subscriber = [
                        'yearly_subscriber_amount' => 1000,

                        'yearly_payment_status' => $user->yearly_payment_status,

                        'yearly_payment_date' => $paymentDate->format('F d, Y'),

                        'last_five_days_warning' => $last_five_days_warning,
                    ];
                }


                return response([
                    'msg'=>'All package info',
                    'status'=> true,
                    'data'=> [
                        'current_package' => $current_package,
                        'new_subscriber' => $new_subscriber,
                        'monthly_package' => $monthly_package,
                        'yearly_subscriber' => $yearly_subscriber,
                    ],

                ]);

            }catch(\Exception $e){
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }

        }elseif($name=="upcoming_case_next_date"){
            try{
                $today = $carbon->today();

                $startDate = $today->copy()->addDay();      // tomorrow
                $endDate   = $today->copy()->addDays(7);    // 7th day from today

                $cases = CaseRegistration::with('court','status_name')->where('user_id', $auth_user->id)
                    ->whereBetween('next_date', [$startDate, $endDate])
                    ->orderBy('next_date', 'asc')
                    ->get();

                $case_data = $cases->map(function($row){

                    $lastNextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'=>$row->id,
                        'case_number'=>$row->case_number,
                        'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                        'court_name'=>$row->court ? $row->court->court_name : '',
                        'status_name'=>$row->status_name ? $row->status_name->name : 'No Status',
                        'mobile_no'=>$row->mobile_no,
                        'fixed_for' => optional(optional($lastNextDateCase)->fixed_step)->fixed_for ?? '',
                    ];
                });

                return response([
                    'msg'=>'Upcoming next date',
                    'status'=> true,
                    'data'=>$case_data
                ]);

            }catch(\Exception $e){
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }

        }elseif($name=="upcoming_all_case_next_date"){
            try{
                $today = $carbon->today();

                $startDate = $today->copy()->addDay();      // tomorrow
                $endDate   = $today->copy()->addDays(7);    // 7th day from today

                $upcomingDates = CaseRegistration::with('court','status_name')->where('user_id', $auth_user->id)
                    ->whereBetween('next_date', [$startDate, $endDate])
                    ->orderBy('next_date', 'asc')
                    ->get();


                $pdfDownloadLink = route('upcoming-case-list.download');

                $case_data = $upcomingDates->map(function($row){

                    $lastNextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'=>$row->id,
                        'client_name'=>$row->client_name,
                        'case_number'=>$row->case_number,
                        'gr_case_no'=>$row->gr_case_no,
                        'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                        'court_name'=>$row->court ? $row->court->court_name : '',
                        'status_name'=>$row->status_name ? $row->status_name->name : 'No Status',
                        'mobile_no'=>$row->mobile_no,
                        'fixed_for' => optional(optional($lastNextDateCase)->fixed_step)->fixed_for ?? '',
                    ];
                });

                return response([
                    'msg'=>'Upcoming all next date',
                    'status'=> true,
                    'data'=>$case_data,
                    'upcoming_case_pdf_download_link'=>$pdfDownloadLink,
                ]);

            }catch(\Exception $e){
                return response([
                    'msg' => $e->getMessage(),
                    'status'=> false,
                ]);
            }

        }elseif($name=="upcoming_next_date_case_event"){
            try{
                $today = $carbon->today();

                $startDate = $today->copy()->addDay();      // tomorrow
                //$endDate   = $today->copy()->addDays(30);    // 7th day from today

                $upcomingDates = CaseRegistration::with('court','status_name')->where('user_id', $auth_user->id)
                    //->whereBetween('next_date', [$startDate, $endDate])
                    ->where('next_date', '>=', $startDate)
                    ->orderBy('next_date', 'asc')
                    ->get();

                $caseData = $upcomingDates->map(function($row){
                    return [
                        'id'          => $row->id,
                        'next_date'   => $row->next_date ? date('Y-m-d', strtotime($row->next_date)) : '',
                        'title'       => $row->case_number ?? $row->gr_case_no,
                        'details'     => 'Next hearing on ' . ($row->court ? $row->court->court_name : 'Unknown Court'),
                    ];
                });

                // Group by date
                $grouped = $caseData->groupBy('next_date')->map(function($items, $date){
                    return [
                        'date'   => $date,
                        'events' => $items->map(function($item){
                            return [
                                'id'      => $item['id'],
                                'title'   => $item['title'],
                                'details' => $item['details'],
                            ];
                        })->values()
                    ];
                })->values();


                return response([
                    'msg'=>'Upcoming all next date event',
                    'status'=> true,
                    'data'=>$grouped,
                ]);

            }catch(\Exception $e){
                return response([
                    'msg' => $e->getMessage(),
                    'status'=> false,
                ]);
            }

        }elseif($name=="payment_report"){

            try{
                $paymentReport = Payment::where('user_id', $auth_user->id)
                    ->where('status','completed')
                    ->latest()
                    ->paginate(10);

                $transformedData = $paymentReport->map(function($row){
                    $payment_type = match ($row->payment_type) {
                        "package" => "Premium Payment (New)",
                        "basic_package" => "Basic Payment (New)",
                        "monthly_package" => "Monthly Payment (Premium)",
                        "basic_monthly_package" => "Monthly Payment (Basic)",
                        "new_subscriber" => "Subscriber Payment",
                        "yearly_subscriber" => "Yearly Payment",
                        default => "Unknown Payment Type",
                    };

                    return [
                        'id'=>$row->id,
                        'payment_type'=>$payment_type,
                        'invoice_no'=>$row->invoice_no,
                        'bkash_payment_id'=>$row->bkash_payment_id,
                        'payment_date'=>$row->payment_date ? date('d-m-Y', strtotime($row->payment_date)) : '',
                        'paid_amount'=>$row->paid_amount,
                    ];
                });

                return response([
                    'msg'=>'Payment Report',
                    'status'=> true,
                    'data'=>$transformedData,
                    'pagination' => [
                        'total' => $paymentReport->total(),
                        'per_page' => $paymentReport->perPage(),
                        'current_page' => $paymentReport->currentPage(),
                        'last_page' => $paymentReport->lastPage(),
                        'next_page_url' => $paymentReport->nextPageUrl(),
                        'prev_page_url' => $paymentReport->previousPageUrl(),
                    ],
                ]);

            }catch(\Exception $e){
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }

        }elseif($name=="video_tutorial"){
            try{

                $relativePath = 'video/adv_video.mp4';
                $fullPath = public_path($relativePath);

                if (!file_exists($fullPath)) {
                    return response([
                        'msg' => 'Video not found',
                        'status' => false,
                    ]);
                }

                $videoUrl = asset($relativePath);

                return response([
                    'msg'=>'video Tutorial',
                    'status'=> true,
                    'data'=>$videoUrl
                ]);

            }catch(\Exception $e){
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }

        }elseif($name=='support_token'){
            try{
                $query = SupportToken::query()
                    ->with(['comments', 'added_by']);

                if($auth_user->user_type == 1){
                    $query->where('user_id', $auth_user->id);
                }

                $support_token = $query->orderByDesc('id')->paginate(10);

                $tokenList = $support_token->map(function($row) use ($auth_user){
                    if($auth_user->user_type == 1){
                        $total_comment = $row->comments->whereNull('admin_read_at')->where('type','admin')->count();
                        $client_name = '';
                        $phone = '';
                    }else{
                        $total_comment = $row->comments->whereNull('client_read_at')->where('type','client')->count();
                        $client_name = optional($row->added_by)->title . ' ' . optional($row->added_by)->name;
                        $phone = optional($row->added_by)->phone ?? '';
                    }
                    return [
                        'id'=>$row->id,
                        'date'=>$row->created_at ? Carbon::parse($row->created_at)->setTimezone('Asia/Dhaka')->format('d-m-Y h:i A') : '',
                        'token_no'=>$row->token_no,
                        'token'=>$row->token,
                        'download_url'=>$row->attatchment_id ? tmp_media_file($row->attatchment_id) : null,
                        'total_comment'=>$total_comment,
                        'client_name'=>$client_name,
                        'phone'=>$phone,
                    ];
                });

                return response([
                    'msg' => 'Support Token',
                    'status'=> true,
                    'data'=>$tokenList,
                    'pagination' => [
                        'total' => $support_token->total(),
                        'per_page' => $support_token->perPage(),
                        'current_page' => $support_token->currentPage(),
                        'last_page' => $support_token->lastPage(),
                        'next_page_url' => $support_token->nextPageUrl(),
                        'prev_page_url' => $support_token->previousPageUrl(),
                    ],
                ]);

            }catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="get_district_list"){
            try{
                $districts = District::orderBy('name', 'asc')->get();
                return response([
                    'msg' => 'District List',
                    'status'=> true,
                    'data'=>$districts,
                ]);
            }catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="get_thana_list"){
            try{
                $thanas = Thana::where('district_id', $request->district_id)->orderBy('name', 'asc')->get();
                return response([
                    'msg' => 'Thana List',
                    'status'=> true,
                    'data'=>$thanas,
                ]);
            }catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="fixed_for_list"){
            try{

                $fixedForSteps = FixedForStep::where('user_id', $auth_user->id)
                    ->where('status', 1)
                    ->orderBy('id', 'ASC')
                    ->get();

                return response([
                    'msg' => 'Fixed For/Step List',
                    'status'=> true,
                    'data'=>$fixedForSteps,
                ]);

            }
            catch (\Exception $e) {
                // Handle the exception
                 info($e->getMessage());
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }

        }elseif($name=="sp_fixed_for_list"){
            try{

                $query = FixedForStep::with(['user', 'fixedForUsed'])
                    ->where('status', 1);

                if ($request->fixed_for) {
                    $query->where('fixed_for', 'like', '%' . $request->fixed_for . '%');
                }

                $fixed_for_steps = $query->orderBy('id', 'ASC')->paginate(10);

                $fixedForSteps = $fixed_for_steps->through(function ($row) {

                    $clientName = $row->user
                        ? trim(($row->user->title ?? '') . ' ' . ($row->user->name ?? ''))
                        : 'Admin';

                    return [
                        'id'          => $row->id,
                        'fixed_for'   => $row->fixed_for,
                        'status'      => $row->status,
                        'total_used'  => $row->fixedForUsed->count(),
                        'client'      => $clientName,
                    ];
                });

                return response([
                    'msg' => 'Fixed For/Step List',
                    'status'=> true,
                    'data'=>$fixedForSteps,
                    'pagination' => [
                        'total' => $fixed_for_steps->total(),
                        'per_page' => $fixed_for_steps->perPage(),
                        'current_page' => $fixed_for_steps->currentPage(),
                        'last_page' => $fixed_for_steps->lastPage(),
                        'next_page_url' => $fixed_for_steps->nextPageUrl(),
                        'prev_page_url' => $fixed_for_steps->previousPageUrl(),
                    ],

                ]);

            }
            catch (\Exception $e) {
                // Handle the exception
                 info($e->getMessage());
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }

        }elseif($name=="get_fixed_for"){
            try{

                $admin_fixed_for_ids = FixedForStep::where('status',1)
                    ->whereNull('user_id')
                    ->pluck('id')
                    ->toArray();

                $adv_fixed_for_ids = FixedForStep::where('user_id',$auth_user->id)
                    ->where('status',1)
                    ->pluck('id')
                    ->toArray();

                $all_fixed_for_ids = array_merge($admin_fixed_for_ids,$adv_fixed_for_ids);

                $fixed_for_steps = FixedForStep::whereIn('id',$all_fixed_for_ids)
                    ->orderBy('fixed_for','ASC')
                    ->get();

                $fixedForSteps = $fixed_for_steps->map(function($row){
                    return [
                        'id'=>$row->id,
                        'fixed_for'=>$row->fixed_for,
                    ];
                });

                return response([
                    'msg' => 'Get Fixed For/Step',
                    'status'=> true,
                    'data'=>$fixedForSteps,
                ]);

            }
            catch (\Exception $e) {
                // Handle the exception
                 info($e->getMessage());
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="edit_fixed_for"){
            try {

                $editFixedFor = FixedForStep::findOrFail($request->id);
                // Return the response
                return response([
                    'msg'=>'Edit Fixed For/Step',
                    'status'=> true,
                    'data'=>$editFixedFor
                ]);

            } catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="get_notice"){

            try{

                $notice_board = NoticeBoard::where('status', 1)->orderBy('position','DESC')->get();

                $notices = $notice_board->pluck('notice')->toArray(); // Get only 'notice' column values

                $noticeString = implode('; ', $notices); // Join with semicolon

                return response([
                    'msg' => 'Notice Board List',
                    'status' => true,
                    'data' => $noticeString, // Single string of notices
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="court_list"){
            try{

                $query = CourtDetail::where('status', 1)
                    ->where('user_id', $auth_user->id);


                if ($request->search_text) {
                    $search = trim($request->search_text);
                    $query->where('court_name', 'LIKE', "%{$search}%");
                }

                if ($request->status !== '' && $request->status !== null) {
                    $query->where('status', $request->status);
                }

                $court_list = $query->orderBy('court_name','ASC')->get();

                $courtList = $court_list->map(function($row){
                    return [
                        'id'=>$row->id,
                        'court_name'=>$row->court_name,
                        'location'=>$row->location,
                        'status'=>$row->status,
                    ];
                });


                return response([
                    'msg' => 'Court List',
                    'status' => true,
                    'data' => $courtList, // Single string of notices
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="edit_court"){
            try {

                $editCourt = CourtDetail::findOrFail($request->id);
                // Return the response
                return response([
                    'msg'=>'Edit Court',
                    'status'=> true,
                    'data'=>$editCourt
                ]);

            } catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="video_tutorial_gallery"){
            try {
                $videoTutorial = VideoTutorial::where('status', 1)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

                if ($videoTutorial->isEmpty()) {
                    return response([
                        'msg' => 'No video found!',
                        'status' => false,
                        'data' => [],
                    ]);
                }

                $videoTutorialList = $videoTutorial->map(function ($video) {

                    $getYoutubeVideoId = function ($url) {
                        preg_match('/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([^\s&]+)/', $url, $matches);
                        return $matches[1] ?? null;
                    };

                    $videoFileUrl = $video->video_type === 'uploaded' && $video->uploaded_video
                        ? asset('storage/' . $video->uploaded_video)
                        : null;

                    $youtubeId = $getYoutubeVideoId($video->youtube_link);

                    $youtubeEmbedUrl = $video->video_type === 'youtube_link' && $youtubeId
                        ? 'https://www.youtube.com/watch?v=' . $youtubeId
                        : null;

                    return [
                        'id' => $video->id,
                        'title' => $video->title,
                        'description' => $video->description,
                        'time_duration' => $video->time_duration,
                        'video_type' => $video->video_type,
                        'uploaded_video' => $videoFileUrl,
                        'youtube_link' => $youtubeEmbedUrl,
                        'thumbnail' => $video->thumbnail ? asset('storage/' . $video->thumbnail) : null,
                    ];
                });

                return response([
                    'msg' => 'Video Tutorial List',
                    'status' => true,
                    'data' => $videoTutorialList,
                    'pagination' => [
                        'total' => $videoTutorial->total(),
                        'per_page' => $videoTutorial->perPage(),
                        'current_page' => $videoTutorial->currentPage(),
                        'last_page' => $videoTutorial->lastPage(),
                        'next_page_url' => $videoTutorial->nextPageUrl(),
                        'prev_page_url' => $videoTutorial->previousPageUrl(),
                    ],
                ]);
            } catch (\Exception $ex) {
                info($ex->getMessage());
                return response([
                    'msg' => 'Something went wrong.',
                    'status' => false,
                ]);
            }

        }elseif($name=="terms_and_conditions"){
            try{

                \DB::beginTransaction();

                $terms_condition = TermsCondition::first();
                if (!$terms_condition || !$terms_condition->upload_file) {
                    throw new \Exception("Terms & Condition file not found");
                }

                \DB::commit();

                return response([
                    'msg'=>"Terms & Condition data",
                    'status'=> true,
                    'data'   =>[
                        'uploaded_file'=>asset('terms_condition/' .$terms_condition->upload_file)
                    ]
                ]);

            }catch(\Exception $e){
                \DB::rollBack();
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="return_policy"){
            try{

                \DB::beginTransaction();

                $return_policy = ReturnPolicy::first();
                if (!$return_policy || !$return_policy->upload_file) {
                    throw new \Exception("Return Policy file not found");
                }

                \DB::commit();

                return response([
                    'msg'=>"Return Policy data",
                    'status'=> true,
                    'data'   =>[
                        'uploaded_file'=>asset('return_policy/' .$return_policy->upload_file)
                    ]
                ]);

            }catch(\Exception $e){
                \DB::rollBack();
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="pending_next_date_case_list"){
            try{

                $today = $carbon->today();

                $pendingNextDate = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereNotIn('status', [5,6,7])
                    ->whereDate('next_date', '<', $today);

                if($request->search_text){
                    $text = $request->search_text;
                     $pendingNextDate->where(function($query) use ($text) {
                        $query->where('case_number', $text)
                            ->orWhere('gr_case_no', $text)
                            ->orWhere('client_name', 'like', '%' . $text . '%')
                            ->orWhere('mobile_no', $text);
                    });
                }

                $pdfDownloadLink = route('pending-next-case-list.download');

                $notUpdatedNextDate = $pendingNextDate->get();

                if ($notUpdatedNextDate->isEmpty()) {
                    return response([
                        'msg' => 'No cases found based on your search',
                        'status' => false,
                        'total_pending' => 0,
                        'data' => [],
                        'pending_next_date_case_list_pdf_download_link' => $pdfDownloadLink,
                    ]);
                }

                $count = $notUpdatedNextDate->count();

                $notUpdatedNextDateCases = $notUpdatedNextDate->map(function ($row) {

                    $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'=>$row->id,
                        'district'=>$row->district ? $row->district->name : '',
                        'thana'=>$row->thana ? $row->thana->name : '',
                        'category'=>$row->category ? $row->category->case_category : 'No Category',
                        'category_id'=>$row->category_id,
                        'gr_case_no'=>$row->gr_case_no,
                        'case_number'=>$row->case_number,
                        'case_date'=>$row->case_date,
                        'client_name'=>$row->client_name,
                        'other_side'=>$row->other_side,
                        'court_id'=>$row->court_id,
                        'court_name'=>optional($row->court)->court_name,
                        'mobile_no'=>$row->mobile_no,
                        'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                        'status_name'=>$row->status_name ? $row->status_name->name : 'No Status',
                        'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                        'status'=>$row->status,
                    ];
                });

                $caseCount = CaseRegistration::where('user_id', $auth_user->id)->whereNotIn('status', [5, 6, 7])->count();

                $packages = Package::orderBy('case_limit', 'asc')->get();


                $userPackage = UserWisePackage::where('user_id',$auth_user->id)
                    ->where('package_status','active')
                    ->first();

                if ($userPackage) {
                    $packageName = $userPackage->package_id == 1
                        ? 'Basic' : 'Premium (' .optional($userPackage->user_package_name)->name . ')';

                    $packageLimit = $userPackage->package_id == 1
                        ? 3 : optional($userPackage->user_package_name)->case_limit;

                }else{
                    $packageName ='Basic';
                    $packageLimit = 3;
                }

                return response([
                    'msg' => 'Missed or Pending Next Date List',
                    'status'=> true,
                    'total_pending'=>$count,
                    'data'=>$notUpdatedNextDateCases,
                    'pending_next_date_case_list_pdf_download_link'=>$pdfDownloadLink,
                    'package_name' =>$packageName,
                    'package_limit' =>$packageLimit,
                    'case_count' =>$caseCount,
                    'new_subscriber_status' => $auth_user->new_subscriber_status,
                    'monthly_payment_status' =>$auth_user->monthly_payment_status,
                    'yearly_payment_status' => $auth_user->yearly_payment_status,
                    'current_user_pkg_id' => $auth_user->current_user_pkg_id,
                    'now_day_count' => now()->day,

                ]);

            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => $e->getMessage(),
                    'status'=> false,

                ]);
            }
        }elseif($name=="project_feature"){
            try{

                \DB::beginTransaction();

                $features = Feature::first();
                if (!$features || !$features->upload_file) {
                    throw new \Exception("Project Feature file not found");
                }

                \DB::commit();

                return response([
                    'msg'=>"Project Feature data",
                    'status'=> true,
                    'data'   =>[
                        'uploaded_file'=>asset('features/' .$features->upload_file)
                    ]
                ]);

            }catch(\Exception $e){
                \DB::rollBack();
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="app_bar_data"){
            try{

                $today = $carbon->today();

                $total_cases = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereNotIn('status', [5, 6, 7])
                    ->count();

                $user = User::where('id', $auth_user->id)->first();
                $user_package_id = $user->current_user_pkg_id;
                $user_payment    = $user->current_payment_id;
                $banner_status   = $user->banner_status;

                $userPackage = Package::where('id',$user_package_id)->first();


                if ($userPackage) {
                    if($userPackage->id == 1 ){
                        if(empty($user_payment)){
                            $packageName = 'Free Trial';
                        }else{
                            $packageName = 'Standard';
                        }
                    }else{
                        $packageName = 'Premium';
                    }
                    // $packageName = $userPackage->id == 1
                    //     ? 'Basic (Unpackage)' : 'Premium (' .$userPackage->name . ')';

                    if($user_package_id == 1 && empty($user_payment)){
                        $packageLimit = 3;
                    }elseif($user_package_id == 1 && !empty($user_payment)){
                        $packageLimit = 'Unlimited';
                    }elseif($user_package_id != 1){
                        $packageLimit =  $userPackage->case_limit;
                        if ($packageLimit >= 100000) {
                            $packageLimit = 'Unlimited';
                        } else {
                            $packageLimit = $packageLimit;
                        }
                    }

                }else{
                    $packageName ='Free Trial';
                    $packageLimit = 3;
                }

                $notUpdatedNextDate = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereNotIn('status', [5,6,7])
                    ->whereDate('next_date', '<', $today)
                    ->count();

                $today_case = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereDate('next_date', $today)
                    ->count();

                $startDate = $today->copy()->addDay();      // tomorrow
                $endDate   = $today->copy()->addDays(7);    // 7th day from today

                $totalUpcomingDates = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereBetween('next_date', [$startDate, $endDate])
                    ->count();


                $support_token_id = SupportToken::where('user_id', $auth_user->id)
                    ->pluck('id')
                    ->toArray();

                $client_token_comment_count = SupportTokenComment::whereIn('token_id', $support_token_id)
                    ->whereNull('admin_read_at')
                    ->where('type','admin')
                    ->count();

                if (stripos($packageName, 'Standard') !== false) {
                    $pkgDetails = '
                        <!DOCTYPE html>
                        <html lang="en">
                            <head>
                                <meta charset="UTF-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                <title>Package Details</title>
                            </head>
                            <body>
                                <div style="line-height:1.7; font-size:15px;">
                                    <h5>🟡 <strong>Standard Package</strong></h5>
                                    <p>This package includes all essential tools for managing your cases efficiently, but without automated SMS service.</p>
                                    <ul style="margin-left:15px;">
                                        <li>✅ <strong>Case Limit:</strong> ' . $packageLimit . ' cases</li>
                                        <li>✳️ <strong>Next Case Client SMS:</strong> <span style="color:red;">OFF</span></li>
                                        <li>✳️ <strong>Monthly Package SMS:</strong> <span style="color:red;">OFF</span></li>
                                        <li>✳️ <strong>Casual Monthly Payment:</strong> Manual payment every month</li>
                                        <li>⚠️ <strong>Service Suspension Policy:</strong> If monthly payment is not completed between <strong>1–5 dates</strong>,
                                            your <span style="color:red;">Case Entry</span> and <span style="color:red;">Next Date Entry</span> features will be temporarily <strong>disabled</strong> until payment is made.</li>
                                    </ul>
                                    <p>💡 <em>Best for users who want a simple, low-cost solution to manage basic case records without automated SMS notifications.</em></p>
                                </div>
                            </body>
                        </html>
                    ';
                } elseif (stripos($packageName, 'Premium') !== false) {
                    $pkgDetails = '
                        <!DOCTYPE html>
                        <html lang="en">
                            <head>
                                <meta charset="UTF-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                <title>Package Details</title>
                            </head>
                            <body>
                                <div style="line-height:1.7; font-size:15px;">
                                    <h5>🟢 <strong>Premium Package</strong></h5>
                                    <p>This complete professional plan is designed for advocates and law firms needing automation, SMS alerts, and advanced communication tools.</p>
                                    <ul style="margin-left:15px;">
                                        <li>✅ <strong>Case Limit:</strong> ' . $packageLimit . ' cases</li>
                                        <li>✅ <strong>Client SMS:</strong> <span style="color:green;">ON</span> | OFF option available</li>
                                        <li>✅ <strong>Next Date SMS Alert:</strong> Automatically notifies clients before their next hearing date</li>
                                        <li>✅ <strong>Monthly Payment Alert:</strong> Automated SMS reminders for clients</li>
                                        <li>✅ <strong>Package-wise Payment System:</strong> Upgrade or renew easily when case limit is reached</li>
                                        <li>⚠️ <strong>Service Suspension Policy:</strong> If monthly payment is not made between <strong>1–5 dates</strong>,
                                            <span style="color:red;">Next Date </span> and <span style="color:red;">New Case Entry</span> services will be temporarily <strong>paused</strong> until payment confirmation.</li>
                                    </ul>
                                    <p>💼 <em>Recommended for professionals who value automation, time-saving, and seamless communication with clients.</em></p>
                                </div>
                            </body>
                        </html>
                     ';
                } else {
                    $pkgDetails = '
                        <!DOCTYPE html>
                        <html lang="en">
                            <head>
                                <meta charset="UTF-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                                <title>Package Details</title>
                            </head>
                            <body>
                                <div style="line-height:1.7; font-size:15px;">
                                    <h5>🆓 <strong>Free Package</strong></h5>
                                    <p>This entry-level plan lets you explore the system and understand its features before upgrading.</p>
                                    <ul style="margin-left:15px;">
                                        <li>✅ <strong>Case Limit:</strong> ' . $packageLimit . ' cases</li>
                                        <li>🚫 <strong>SMS Service:</strong> Not available</li>
                                        <li>⚠️ <strong>Upgrade Notice:</strong> Once your case limit is reached, please upgrade to a paid plan to continue using case entry services.</li>
                                    </ul>
                                    <p>💡 <em>Ideal for new users who want to try the platform before subscribing to a premium plan.</em></p>
                                </div>
                            </body>
                        </html>
                    ';
                }


                return response([
                    'msg' => 'Home Data',
                    'status' => true,
                    'data' => [
                        'total_cases' => $total_cases,
                        'package_limit'=>$packageLimit,
                        'package_name' => $packageName,
                        'today_case'  => $today_case,
                        'not_updated_pending_next_date' => $notUpdatedNextDate,
                        'total_upcoming_next_date' => $totalUpcomingDates,
                        'support_token_count' => $client_token_comment_count,
                        'banner_status' => $banner_status,
                        'pkg_details' => $pkgDetails
                    ]
                ]);


            }
            catch (\Exception $e) {
                // Handle the exception
                 info($e->getMessage());
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }

        }elseif($name=="today_case_list"){
            try{
                $today = $carbon->today();

                $todayCaseData = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereDate('next_date', $today)
                    ->orderBy('next_date','asc');


                if($request->search_text){
                    $text = $request->search_text;
                     $todayCaseData->where(function($query) use ($text) {
                        $query->where('case_number', $text)
                            ->orWhere('client_name', 'like', '%' . $text . '%')
                            ->orWhere('mobile_no', $text)
                            ->orWhere('gr_case_no', $text);
                    });
                }

                $today_case = $todayCaseData->get();

                $pdfDownloadLink = route('today-case-list.download');

                $todayCaseList = $today_case->map(function ($row) {
                    $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'=>$row->id,
                        'district'=>$row->district ? $row->district->name : '',
                        'thana'=>$row->thana ? $row->thana->name : '',
                        'category'=>$row->category ? $row->category->case_category : 'No Category',
                        'category_id'=>$row->category_id,
                        'gr_case_no'=>$row->gr_case_no,
                        'case_number'=>$row->case_number,
                        'case_date'=>$row->case_date,
                        'client_name'=>$row->client_name,
                        'other_side'=>$row->other_side,
                        'court_id'=>$row->court_id,
                        'court_name'=>optional($row->court)->court_name,
                        'mobile_no'=>$row->mobile_no,
                        'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                        'status_name'=>$row->status_name ? $row->status_name->name : 'No Status',
                        'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                        'status'=>$row->status,
                    ];
                });

                return response([
                    'msg' => 'Today Case List',
                    'status' => true,
                    'data' => $todayCaseList,
                    'today_case_list_download_link' => $pdfDownloadLink,
                ]);


            }catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => $e->getMessage(),
                    'status'=> false,

                ]);
            }
        }elseif($name=="privacy_policy"){
            try{

                $terms_condition = TermsCondition::first();
                if (!$terms_condition || !$terms_condition->upload_file) {
                    throw new \Exception("Terms & Condition file not found");
                }

                $faq_support = FaqSupport::first();
                if (!$faq_support || !$faq_support->faq_file) {
                    throw new \Exception("FAQ support file not found");
                }

                $return_policy = ReturnPolicy::first();
                if (!$return_policy || !$return_policy->upload_file) {
                    throw new \Exception("Return Policy file not found");
                }
                return response()->json([
                    'msg'=>"Privacy Policy",
                    'status'=> true,
                    'data'   =>[
                        'terms_condition'=>asset('terms_condition/' .$terms_condition->upload_file),
                        'faq_support'=>asset('faq_support/' .$faq_support->faq_file),
                        'return_policy'=>asset('return_policy/' .$return_policy->upload_file)
                    ]
                ]);

            }catch(\Exception $e){

                return response([
                    'msg' => $e->getMessage(),
                    'status'=> false,
                ]);
            }
        }elseif($name=="support_token_comment_details"){
            try{
                $token = SupportToken::find($request->token_id);
                $tokenData = [
                    'id' => $token->id,
                    'token' => $token->token,
                    // 'download_url' => $token->attatchment_id
                    //     ? route('api-support-token.download_media', ['id' => $token->attatchment_id, 'suffix' => ''], true)
                    //     : null,
                    'download_url'=>$token->attatchment_id ? tmp_media_file($token->attatchment_id) : null,
                ];

                $comments = SupportTokenComment::where('token_id', $token->id)->orderBy('id','DESC')->get();

                $commentList = $comments->map(function ($row) {
                    return [
                        'id'=>$row->id,
                        'token_id'=>$row->token_id,
                        'comment'=>$row->token_comment,
                        'user_type'=>$row->type,
                        // 'download_url' =>$row->attatchment_id
                        //     ? route('api-support-comment-token.download_media', ['id' => $row->attatchment_id, 'suffix' => 'support_comment_attachment'], true)
                        //     : null,
                        'download_url'=>$row->attatchment_id ? tmp_media_file($row->attatchment_id) : null,
                        'created_at'=>Carbon::parse($row->created_at)->diffForHumans(),
                    ];
                });

                $field = $auth_user->user_type == 1 ? 'admin_read_at' : 'client_read_at';
                $type  = $auth_user->user_type == 1 ? 'admin' : 'client';

                $commentUpdate = SupportTokenComment::where('token_id', $request->token_id)
                    ->where('type', $type)
                    ->whereNull($field)
                    ->update([$field => Carbon::now()->toDateTimeString()]);

                return response()->json([
                    'msg' => 'Support Token Comment',
                    'status'=> true,
                    'data'   => [
                        'tokenData'=>$tokenData,
                        'token_comment'=>$commentList,
                        'commentUpdate'=>$commentUpdate,
                    ]
                ]);

            }catch(\Exception $e){
                return response()->json([
                    'msg' => $e->getMessage(),
                    'status'=> false,
                ]);
            }
        }elseif($name=='note_list'){
            try{
                $notes = Note::where( 'user_id',$auth_user->id)
                    ->orderByDesc('id')
                    ->paginate(10);

                $noteList = $notes->map(function($row){
                    return [
                        'id'=>$row->id,
                        'date'=>$row->created_at ? Carbon::parse($row->created_at)->setTimezone('Asia/Dhaka')->format('d-m-Y h:i A') : '',
                        'title'=>$row->title,
                        'description'=>$row->description,
                    ];
                });

                return response([
                    'msg' => 'Note List',
                    'status'=> true,
                    'data'=>$noteList,
                    'pagination' => [
                        'total' => $notes->total(),
                        'per_page' => $notes->perPage(),
                        'current_page' => $notes->currentPage(),
                        'last_page' => $notes->lastPage(),
                        'next_page_url' => $notes->nextPageUrl(),
                        'prev_page_url' => $notes->previousPageUrl(),
                    ],
                ]);

            }catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="book_list"){
            try{
                $books = Book::with('chapters.subchapters')->orderBy('id','ASC')->get();

                $bookData = $books->map(function ($row) {
                    return [
                        'id' => $row->id,
                        'heading' => $row->heading,
                        'chapters' => $row->chapters->map(function ($chapter) {
                            return [
                                'id' => $chapter->id,
                                'title' => $chapter->title,
                                'url_link' => $chapter->url_link,
                                'subchapters' => $chapter->subchapters->map(function ($subchapter) {
                                    return [
                                        'id' => $subchapter->id,
                                        'title' => $subchapter->title,
                                        'url_link' => $subchapter->url_link,
                                    ];
                                }),
                            ];
                        }),
                    ];
                });

                return response([
                    'msg' => 'Book List',
                    'status'=> true,
                    'data'=>$bookData,
                ]);

            }catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => $e->getMessage(),
                    'status'=> false,

                ]);
            }

        }elseif($name=="archived_case_list"){
            try{

                $case_list = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereIn('status', [5, 6, 7])
                    ->orderBy('id','ASC');

                if($request->search_text){
                    $text = $request->search_text;
                     $case_list->where(function($query) use ($text) {
                        $query->where('case_number', $text)
                            ->orWhere('client_name', 'like', '%' . $text . '%')
                            ->orWhere('mobile_no', $text);
                    });
                }

                if($request->category_id){
                    $case_list->where('category_id', $request->category_id);
                }

                if($request->status_id){
                    $case_list->where('status', $request->status_id);
                }

                if($request->from && $request->to){
                    $from = date('Y-m-d', strtotime($request->from));
                    $to = date('Y-m-d', strtotime($request->to));
                    $case_list->whereDate('next_date','>=',$from)->whereDate('next_date','<=', $to);
                }

                $case_list = $case_list->with(['category','status_name'])->paginate(10);

                $pdfDownloadLink = route('api-archived-case-list.download') . '?' . http_build_query($request->query());
                $excelDownloadLink = route('api-archived-excel-case-list.download') . '?' . http_build_query($request->query());

                $case_data = $case_list->map(function($row){

                    $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'=>$row->id,
                        'district'=>$row->district ? $row->district->name : '',
                        'thana'=>$row->thana ? $row->thana->name : '',
                        'category'=>$row->category ? $row->category->case_category : 'No Category',
                        'category_id'=>$row->category_id,
                        'gr_case_no'=>$row->gr_case_no,
                        'case_number'=>$row->case_number,
                        'case_date'=>$row->case_date,
                        'client_name'=>$row->client_name,
                        'other_side'=>$row->other_side,
                        'court_id'=>$row->court_id,
                        'court_name'=>optional($row->court)->court_name,
                        'mobile_no'=>$row->mobile_no,
                        'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                        'status_name'=>$row->status_name ? $row->status_name->name : 'No Status',
                        'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                        'status'=>$row->status,
                        'case_details_pdf_dowload_link'=> route('case-details-download.download', ['id' => $row->id]),
                    ];
                });


                $caseCount = CaseRegistration::where('user_id', $auth_user->id)->whereIn('status', [5, 6, 7])->count();

                return response([
                    'msg'=>'Archived Case list',
                    'status'=> true,
                    'data'=> $case_data,
                    'pagination' => [
                        'total' => $case_list->total(),
                        'per_page' => $case_list->perPage(),
                        'current_page' => $case_list->currentPage(),
                        'last_page' => $case_list->lastPage(),
                        'next_page_url' => $case_list->nextPageUrl(),
                        'prev_page_url' => $case_list->previousPageUrl(),
                    ],

                    'case_count' =>$caseCount,
                    'pdf_download_link' => $pdfDownloadLink,
                    'excel_download_link' => $excelDownloadLink,
                ]);

            }catch(\Exception $e){
                info($e->getMessage());
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="sp_get_client_category_list_v2"){
            try{

                $categories = ClientCategory::where('status',1)->orderBy('client_category','ASC')->get();

                $categoryList = $categories->map(function($row){
                    return [
                        'id'=>$row->id,
                        'name'=>$row->client_category,
                    ];
                });


                return response([
                    'msg' => 'Client Category List',
                    'status' => true,
                    'data' => $categoryList, // Single string of notices
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="sp_get_client_list_v2"){
            try{

                $client_list = User::where('user_type',1)->where('status',1)->orderBy('name','asc')->get();

                $clientList = $client_list->map(function($row){
                    return [
                        'id'=>$row->id,
                        'name'=>$row->title .' '. $row->name,
                    ];
                });


                return response([
                    'msg' => 'Client List',
                    'status' => true,
                    'data' => $clientList, // Single string of notices
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="sp_get_client_status_list_v2"){
            try{

                $status_array = [
                    1=>'Active',
                    2=>'Inactive',
                    3=>'Trial',
                    4=>'Paid',
                ];

                $statusList = collect($status_array)->map(function($name, $id){
                    return [
                        'id'   => $id,
                        'name' => $name,
                    ];
                })->values();


                return response([
                    'msg' => 'Client status list',
                    'status' => true,
                    'data' => $statusList, // Single string of notices
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="sp_all_advocates_list_v2"){
            try{
                $advocates = User::with(['category', 'district', 'total_case_count', 'user_feedback'])
                    ->latest()
                    ->where('user_type',1);

                if ($request->filled('status_type')) {
                    if ($request->status_type == 'approved') {
                        $advocates->where('status', 1);
                    } elseif ($request->status_type == 'pending') {
                        $advocates->where('status', 0);
                    }
                }elseif ($request->filled('status_id')) {
                    switch ($request->status_id) {
                        case 1:
                            $advocates->where('status', 1); // Active
                            break;
                        case 2:
                            $advocates->where('status', 0); // Pending
                            break;
                        case 3:
                            $advocates->where('status', 1)->where('new_subscriber_status', 0); // Trial
                            break;
                        case 4:
                            $advocates->where('status', 1)->where('new_subscriber_status', 1); // Paid
                            break;
                    }
                }else {
                    $advocates->whereIn('status', [0, 1]);
                }

                if($request->client_id){
                    $advocates->where('id', $request->client_id);
                }

                if($request->search_text){
                    $text = $request->search_text;
                    $advocates->where(function($q) use($text){
                        $q->where('email', $text);
                        $q->orWhere('phone', $text);
                    });
                }

                if($request->category_id){
                    $advocates->where('category_id', $request->category_id);
                }

                if($request->district_id){
                    $advocates->where('district_id', $request->district_id);
                }

                if ($request->filled('status_id')) {
                    switch ($request->status_id) {
                        case 1:
                            $advocates->where('status', 1); // Active
                            break;
                        case 2:
                            $advocates->where('status', 0); // Inactive
                            break;
                        case 3:
                            $advocates->where('status', 1)->where('new_subscriber_status', 0); // Trial
                            break;
                        case 4:
                            $advocates->where('status', 1)->where('new_subscriber_status', 1); // Paid
                            break;
                    }
                }

                if($request->from && $request->to){
                    $from = date('Y-m-d', strtotime($request->from));
                    $to = date('Y-m-d', strtotime($request->to));
                    $advocates->whereDate('reg_date','>=',$from)->whereDate('reg_date','<=', $to);
                }


                $advocates = $advocates->paginate(10)->withQueryString();

                $advocateData = $advocates->map(function($row){

                    return [
                        'id'=>$row->id,
                        'user_image' =>tmp_media_file($row->media_img_id),
                        'name'=>$row->title .' '. $row->name,
                        'email'=>$row->email,
                        'phone'=>$row->phone,
                        'device_check'=>$row->device_check == 'mobile_app' ? 'mobile_app' : 'web',
                        'licence_no'=>$row->licence_no,
                        'category'=>$row->category ? $row->category->client_category : '',
                        'district'=>$row->district ? $row->district->name : '',
                        'address'=>$row->address,
                        'reg_date'=>$row->reg_date ? date('d-m-Y h:i A',strtotime($row->reg_date)) : '',
                        'total_case_count'=>$row->total_case_count->count() ?? 0,
                        'active_inactive_status'=>$row->status == 1 ? 'Active' : 'Inactive',
                        'trail_paid_status'=>$row->status == 1 && $row->new_subscriber_status == 0 ? 'Trial' : 'Paid',
                        'total_feedback'=>$row->user_feedback->count() ?? 0,
                    ];
                });

                return response([
                    'msg'=>'Client list',
                    'status'=> true,
                    'data'=> $advocateData,
                    'pagination' => [
                        'total' => $advocates->total(),
                        'per_page' => $advocates->perPage(),
                        'current_page' => $advocates->currentPage(),
                        'last_page' => $advocates->lastPage(),
                        'next_page_url' => $advocates->nextPageUrl(),
                        'prev_page_url' => $advocates->previousPageUrl(),
                    ],

                ]);
            }catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="sp_feedback_list_v2"){
            try{

                $feedbacks = UserFeedback::where('user_id', $request->user_id)->latest()->get();

                $feedbackList = $feedbacks->map(function($row){
                    return [
                        'id'=>$row->id,
                        'feedback'=>$row->feedback,
                    ];
                });


                return response([
                    'msg' => 'Feedback List',
                    'status' => true,
                    'data' => $feedbackList, // Single string of notices
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="sp_dashboard_data_v2"){
            try{
                $totalClientData = User::selectRaw('
                    COUNT(*) as total_client,
                    COUNT(CASE WHEN status = 1 THEN 1 END) as approve_client,
                    COUNT(CASE WHEN status = 0 THEN 1 END) as pending_client
                ')
                ->where('user_type', 1)
                ->first();

                $totalPayment = Payment::where('status','completed')->sum('paid_amount');

                $currentMothPayment = Payment::where('status','completed')
                    ->whereMonth('payment_date', Carbon::now()->month)
                    ->whereYear('payment_date', Carbon::now()->year)
                    ->sum('paid_amount');

                // $activeUsers = User::where('user_type', 1)
                //     ->where('status', 1)
                //     ->whereIn('id', function ($query) {
                //         $query->select('user_id')
                //             ->from('login_logs')
                //             ->whereNull('logout_at')
                //             ->groupBy('user_id');
                //     })
                //     ->with('activeDevices:id,user_id,device_check')
                //     ->get();



                // $activeUsers = User::where('user_type', 1)
                //     ->where('status', 1)
                //     ->leftJoinSub(
                //         DB::table('login_logs')
                //             ->select('user_id', DB::raw('MAX(login_at) as last_login_at'))
                //             ->groupBy('user_id'),
                //         'last_logins',
                //         'last_logins.user_id',
                //         '=',
                //         'users.id'
                //     )
                //     ->whereNotNull('last_login_at')
                //     ->whereNull('logout_at')
                //     ->orderByDesc('last_login_at')
                //     ->with('activeDevices:id,user_id,device_check')
                //     ->select('users.*')
                //     ->get();

                $activeUsers = User::where('users.user_type', 1)
                    ->where('users.status', 1)
                    ->leftJoinSub(
                        DB::table('login_logs')
                            ->select(
                                'user_id',
                                DB::raw('MAX(login_at) as last_login_at'),
                                DB::raw('MAX(logout_at) as last_logout_at')
                            )
                            ->groupBy('user_id'),
                        'last_logins',
                        'last_logins.user_id',
                        '=',
                        'users.id'
                    )
                    ->whereNotNull('last_login_at')
                    ->whereNull('last_logout_at') // ✅ this now works
                    ->orderByDesc('last_login_at')
                    ->with('activeDevices:id,user_id,device_check')
                    ->select('users.*')
                    ->get();

                $activeUsersApi = $activeUsers->map(function ($user) {

                    $devices = $user->activeDevices
                        ? $user->activeDevices->pluck('device_check')->unique()->values()
                        : collect();

                    return [
                        'id'        => $user->id,
                        'full_name' => trim(($user->title ?? '') . ' ' . ($user->name ?? '')),
                        'devices'   => $devices,
                    ];
                });






                $activeUserCount = LoginLog::whereNull('logout_at')
                    ->whereIn('user_id', function ($q) {
                        $q->select('id')
                        ->from('users')
                        ->where('user_type', 1)
                        ->where('status', 1);
                    })
                    ->distinct('user_id')
                    ->count('user_id');

                return response([
                    'msg' => 'Dashboard List',
                    'status' => true,
                    'data' => [
                        'total_payment_amount' => $totalPayment,
                        'current_month_payment_amount' => $currentMothPayment,
                        'total_client'=>$totalClientData['total_client'],
                        'approve_client'=>$totalClientData['approve_client'],
                        'pending_client'=>$totalClientData['pending_client'],
                        'activeUserCount'=>$activeUserCount,
                        'activeUsersApi'=>$activeUsersApi,
                    ],
                ]);

            }catch(\Exception $e){
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="sp_client_details_v2"){
            try{
                $advocates = User::find($request->client_id);
                $feedbacks = UserFeedback::where('user_id', $advocates->id)->latest()->get();

                $advocateData = [
                    'id'=>$advocates->id,
                    'user_image' =>tmp_media_file($advocates->media_img_id),
                    'name'=>$advocates->title .' '. $advocates->name,
                    'email'=>$advocates->email,
                    'phone'=>$advocates->phone,
                    'device_check'=>$advocates->device_check == 'mobile_app' ? 'mobile_app' : 'web',
                    'licence_no'=>$advocates->licence_no ?? '',
                    'category'=>$advocates->category ? $advocates->category->client_category : '',
                    'district'=>$advocates->district ? $advocates->district->name : '',
                    'district_id'=>$advocates->district ? $advocates->district->id : '',
                    'address'=>$advocates->address,
                    'reg_date'=>$advocates->reg_date ? date('d-m-Y h:i A',strtotime($advocates->reg_date)) : '',
                    'total_case_count' => $advocates->total_case_count ? $advocates->total_case_count->count() : 0,
                    'active_inactive_status'=>$advocates->status == 1 ? 'Active' : 'Inactive',
                    'trail_paid_status'=>$advocates->status == 1 && $advocates->new_subscriber_status == 0 ? 'Trial' : 'Paid',
                    'feedbackList' => $feedbacks->map(function($row){
                        return [
                            'id'=>$row->id,
                            'feedback'=>$row->feedback,
                        ];
                    }),
                ];

                return response([
                    'msg'=>'Client Details list',
                    'status'=> true,
                    'data'=> $advocateData,
                ]);
            }catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="sp_payment_report"){

            try{

                $query = Payment::query();

                // Filters
                if ($request->client_id) {
                    $query->where('user_id', $request->client_id);
                }

                if ($request->payment_type) {
                    $query->where('payment_type', $request->payment_type);
                }

                if ($request->from && $request->to) {
                    $from = date('Y-m-d', strtotime($request->from));
                    $to = date('Y-m-d', strtotime($request->to));
                    $query->whereBetween('payment_date', [$from, $to]);
                }

                // Only completed payments
                $query->where('status', 'completed');

                // Sum before pagination
                $totalAmount = (clone $query)->sum('paid_amount');

                // Paginate
                $paymentReport = $query->latest()->paginate(10);

                // Transform
                $transformedData = $paymentReport->getCollection()->map(function ($row) {
                    $payment_type = match ($row->payment_type) {
                        "package" => "Premium Payment (New)",
                        "basic_package" => "Basic Payment (New)",
                        "monthly_package" => "Monthly Payment (Premium)",
                        "basic_monthly_package" => "Monthly Payment (Basic)",
                        "new_subscriber" => "Subscriber Payment",
                        "yearly_subscriber" => "Yearly Payment",
                        default => "Unknown Payment Type",
                    };

                    return [
                        'id' => $row->id,
                        'name' => optional($row->user_info)->title . ' ' . optional($row->user_info)->name,
                        'payment_type' => $payment_type,
                        'invoice_no' => $row->invoice_no,
                        'bkash_payment_id' => $row->bkash_payment_id,
                        'payment_date' => $row->payment_date ? date('d-m-Y', strtotime($row->payment_date)) : '',
                        'paid_amount' => $row->paid_amount,
                    ];
                });

                return response([
                    'msg' => 'Payment Report',
                    'status' => true,
                    'data' => $transformedData,
                    'totalAmount' => $totalAmount,
                    'pagination' => [
                        'total' => $paymentReport->total(),
                        'per_page' => $paymentReport->perPage(),
                        'current_page' => $paymentReport->currentPage(),
                        'last_page' => $paymentReport->lastPage(),
                        'next_page_url' => $paymentReport->nextPageUrl(),
                        'prev_page_url' => $paymentReport->previousPageUrl(),
                    ],
                ]);


            }catch(\Exception $e){
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }

        }elseif($name=="sp_get_payment_type"){
            try{

                $paymentType = [
                    "package" => "Premium Payment (New)",
                    "basic_package" => "Basic Payment (New)",
                    "monthly_package" => "Monthly Payment (Premium)",
                    "basic_monthly_package" => "Monthly Payment (Basic)",
                    "new_subscriber" => "Subscriber Payment",
                    "yearly_subscriber" => "Yearly Payment",
                ];

                $data = collect($paymentType)->map(function ($label, $value) {
                    return [
                        'value' => $value,
                        'label' => $label,
                    ];
                })->values();


                return response([
                    'msg' => 'Payment Type List',
                    'status' => true,
                    'data' => $data, // Single string of notices
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="sp_case_category_list"){

            $query = CaseCategory::with(['user', 'categories_used']);

            if ($request->case_category) {
                $query->where('case_category', 'like', '%' . $request->case_category . '%');
            }
            // Paginate 10 per page
            $caseCategories = $query->orderBy('case_category', 'ASC')->paginate(10)->withQueryString();

            // Transform items while keeping pagination metadata
            $data = $caseCategories->through(function ($row) {
                $clientName = $row->user
                    ? trim(($row->user->title ?? '') . ' ' . ($row->user->name ?? ''))
                    : 'Admin';

                return [
                    'id'            => $row->id,
                    'case_category' => $row->case_category,
                    'status'        => $row->status,
                    'total_used'    => $row->categories_used->count(),
                    'client'        => $clientName,
                ];
            });

            return response()->json([
                'msg'        => 'Case Category List',
                'status'     => true,
                'data'       => $data,
                'pagination' => [
                    'total'         => $caseCategories->total(),
                    'per_page'      => $caseCategories->perPage(),
                    'current_page'  => $caseCategories->currentPage(),
                    'last_page'     => $caseCategories->lastPage(),
                    'next_page_url' => $caseCategories->nextPageUrl(),
                    'prev_page_url' => $caseCategories->previousPageUrl(),
                ],
            ]);


        }elseif($name=="sp_client_edit"){
            try{

                $reference_users = User::where('user_type',4)->get();
                $userinfo  = User::findOrFail($request->id);

                return response([
                    'msg' => 'Client Edit',
                    'status' => true,
                    'data' => $userinfo,
                    'reference_users'=>$reference_users,
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception

                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="sp_case_filtering_reports"){
            try{

                $filtersApplied = false;

                $query = CaseRegistration::query();

                if ($request->search_key) {
                    $searchKey = trim($request->search_key);

                    $query->where(function ($q) use ($searchKey) {
                        $q->where('mobile_no', $searchKey)
                        ->orWhere('case_number', $searchKey)
                        ->orWhere('gr_case_no', $searchKey);
                    });

                    $filtersApplied = true;
                }

                if (!$filtersApplied) {
                    return response()->json([
                        'msg' => 'No filters found',
                        'status' => false,
                        'data' => [],
                    ]);
                }

                $all_case_fileter = $query->latest()->get();


                $responseData = $all_case_fileter->map(function ($report) {

                    $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $report->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'          => $report->id,
                        'cort_name'   => $report->court ? $report->court->court_name : null,
                        'district'    =>$report->district ? $report->district->name : '',
                        'thana'       =>$report->thana ? $report->thana->name : '',
                        'category'    => $report->category->case_category ?? null,
                        'category_id' => $report->category_id,
                        'gr_case_no'  => $report->gr_case_no,
                        'case_number' => $report->case_number,
                        'case_date'   => $report->case_date,
                        'client_name' => $report->client_name,
                        'other_side'  => $report->other_side,
                        'mobile_no'   => $report->mobile_no,
                        'next_date'   => $report->next_date ? date('d-m-Y', strtotime($report->next_date)) : '',
                        'status'      => $report->status_name->name ?? null,
                        'fixed_for'   => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                    ];
                });

                return response([
                    'msg' => 'Case Filtering Report List',
                    'status' => true,
                    'data' =>$responseData,
                ]);

            } catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="crud_log_details"){
            try{

                $logDetails = CrudLog::with(['added_by','caseDetails'])
                    ->orderBy('id','desc')
                    ->paginate(50)
                    ->withQueryString();

                $logList = $logDetails->map(function ($row) {

                    return [
                        'id'          => $row->id,
                        'name'        => trim(
                            (optional($row->added_by)->title ?? '') . ' ' .
                            (optional($row->added_by)->name ?? '')
                        ),
                        'phone'       => optional($row->added_by)->phone ?? '',
                        'case_number' => optional($row->caseDetails)->case_number ?? '',
                        'gr_case_no' => optional($row->caseDetails)->gr_case_no ?? '',
                        'device_name' => $row->device_check === 'mobile' ? 'Mobile App' : 'Web',
                        'description' => $row->description,
                        'device'      => $row->device_name,
                        'platform'    => $row->device_platform,
                        'ip'          => $row->device_ip,
                        'created_at' =>\Carbon\Carbon::parse($row->sent_at)->timezone('Asia/Dhaka')->format('d-m-Y h:i A'),
                    ];
                });

                return response([
                    'msg' => 'Crud Log List',
                    'status' => true,
                    'data' => $logList,
                    'pagination' => [
                        'total' => $logDetails->total(),
                        'per_page' => $logDetails->perPage(),
                        'current_page' => $logDetails->currentPage(),
                        'last_page' => $logDetails->lastPage(),
                        'next_page_url' => $logDetails->nextPageUrl(),
                        'prev_page_url' => $logDetails->previousPageUrl(),
                    ],
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="login_log_details"){
            try{

                $logDetails = LoginLog::with(['added_by'])
                    ->orderBy('id','desc')
                    ->paginate(50)
                    ->withQueryString();

                $logList = $logDetails->map(function ($row) {

                    return [
                        'id'          => $row->id,
                        'name'        => trim(
                            (optional($row->added_by)->title ?? '') . ' ' .
                            (optional($row->added_by)->name ?? '')
                        ),
                        'phone'       => optional($row->added_by)->phone ?? '',
                        'device_name' => $row->device_check === 'mobile' ? 'Mobile App' : 'Web',
                        'created_at' =>\Carbon\Carbon::parse($row->login_at)->timezone('Asia/Dhaka')->format('d-m-Y h:i A'),
                        'photo' => tmp_media_file(optional($row->added_by)->media_img_id),

                    ];
                });

                return response([
                    'msg' => 'Login Log List',
                    'status' => true,
                    'data' => $logList,
                    'pagination' => [
                        'total' => $logDetails->total(),
                        'per_page' => $logDetails->perPage(),
                        'current_page' => $logDetails->currentPage(),
                        'last_page' => $logDetails->lastPage(),
                        'next_page_url' => $logDetails->nextPageUrl(),
                        'prev_page_url' => $logDetails->previousPageUrl(),
                    ],
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="sp_client_case_report"){
            try{

                $case_infos = CaseRegistration::query();

                if ($request->client_id) {
                    $case_infos->where('user_id', $request->client_id);
                }

                if ($request->category_id) {
                    $case_infos->where('category_id', $request->category_id);
                }

                if ($request->status_id) {
                    $case_infos->where('status', $request->status_id);
                }

                $case_infos = $case_infos->latest()->paginate(30)->withQueryString();


                $caseReport = $case_infos->map(function ($row) {

                    $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                        ->orderByDesc('next_date')
                        ->first();

                    return [
                        'id'=>$row->id,
                        'district'=>$row->district ? $row->district->name : '',
                        'thana'=>$row->thana ? $row->thana->name : '',
                        'category'=>$row->category ? $row->category->case_category : 'No Category',
                        'category_id'=>$row->category_id,
                        'gr_case_no'=>$row->gr_case_no,
                        'case_number'=>$row->case_number,
                        'case_date'=>$row->case_date,
                        'client_name'=>$row->client_name,
                        'other_side'=>$row->other_side,
                        'court_id'=>$row->court_id,
                        'court_name'=>optional($row->court)->court_name,
                        'mobile_no'=>$row->mobile_no,
                        'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                        'status_name'=>$row->status_name ? $row->status_name->name : 'No Status',
                        'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                        'status'=>$row->status,
                        'sms_status'=>$row->sms_status,
                        //'case_details_pdf_dowload_link'=> route('case-details-download.download', ['id' => $row->id]),
                        'remarks'=>$row->remarks,
                    ];
                });

                return response([
                    'msg' => 'Client Report List',
                    'status' => true,
                    'data' => $caseReport,
                    'pagination' => [
                        'total' => $case_infos->total(),
                        'per_page' => $case_infos->perPage(),
                        'current_page' => $case_infos->currentPage(),
                        'last_page' => $case_infos->lastPage(),
                        'next_page_url' => $case_infos->nextPageUrl(),
                        'prev_page_url' => $case_infos->previousPageUrl(),
                    ],
                ]);
            }
            catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }elseif($name=="sp_token_reply_list"){
            try{
                $token = SupportTokenReply::where( 'status', 1)
                    ->orderByDesc('id')
                    ->paginate(5)
                    ->withQueryString();

                $replyList = $token->map(function($row){
                    return [
                        'id'=>$row->id,
                        'title'=>$row->title,
                        'created_at'=>$row->created_at ? Carbon::parse($row->created_at)->setTimezone('Asia/Dhaka')->format('d-m-Y h:i A') : '',
                        'statis'=>$row->status,
                    ];
                });

                return response([
                    'msg' => 'Support Token Reply List',
                    'status'=> true,
                    'data'=>$replyList,
                    'pagination' => [
                        'total' => $token->total(),
                        'per_page' => $token->perPage(),
                        'current_page' => $token->currentPage(),
                        'last_page' => $token->lastPage(),
                        'next_page_url' => $token->nextPageUrl(),
                        'prev_page_url' => $token->previousPageUrl(),
                    ],
                ]);

            }catch (\Exception $e) {
                // Handle the exception
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,

                ]);
            }
        }elseif($name=="annual_subscription_list"){
            try{

                $query = Payment::where('status', 'completed')
                        ->where('payment_type', 'yearly_subscriber');

                // Sum before pagination
                $totalAmount = (clone $query)->sum('paid_amount');

                // Paginate
                $paymentReport = $query->latest()->paginate(10);

                // Transform
                $transformedData = $paymentReport->getCollection()->map(function ($row) {
                    $payment_type = match ($row->payment_type) {
                        "yearly_subscriber" => "Annual Payment",
                        default => 'N/A',
                    };

                    return [
                        'id' => $row->id,
                        'payment_type' => $payment_type,
                        'invoice_no' => $row->invoice_no,
                        'bkash_payment_id' => $row->bkash_payment_id,
                        'payment_date' => optional($row->payment_date)
                                ? \Carbon\Carbon::parse($row->payment_date)->format('d-m-Y')
                                : '',
                        'paid_amount' => $row->paid_amount,
                    ];
                });

                return response([
                    'msg' => 'Annual Payment List',
                    'status' => true,
                    'data' => $transformedData,
                    'totalAmount' => $totalAmount,
                    'pagination' => [
                        'total' => $paymentReport->total(),
                        'per_page' => $paymentReport->perPage(),
                        'current_page' => $paymentReport->currentPage(),
                        'last_page' => $paymentReport->lastPage(),
                        'next_page_url' => $paymentReport->nextPageUrl(),
                        'prev_page_url' => $paymentReport->previousPageUrl(),
                    ],
                ]);


            }catch(\Exception $e){
                return response([
                    'msg' => 'Something went wrong',
                    'status'=> false,
                ]);
            }
        }

        return response(['msg'=>'Name argument not specified.'], 403);
    }

    public function post(Request $request, $name){

		$atm=ApiTokenManager::init();
		$auth_user=$atm->user();
        $dName   = $atm->deviceName;
		$dPlatform = $atm->platform;
		$dIp   = $atm->deviceIP;

		$carbon=new Carbon;

        if($name=="add_case"){

            $validator = \Validator::make($request->all(), [
                'district_id'=>'required',
                'thana_id'=>'required',
                'client_name'=>[
                    'required',
                    'string',
                    'min:3',
                    new EnglishOnly,
                ],
                'mobile_no' => [
                    'required',
                    'regex:/^\d{11}$/',
                    new EnglishOnly,
                ],
                'case_date' => 'required',
                'case_number' => [
                    'nullable',
                    'required_unless:category_id,3', // validate only if category_id != 3
                    'min:3',
                    'max:150',
                    // 'regex:/^[0-9]+(\/[0-9]+)*$/',
                    'regex:/^\d+\/\d+$/',
                    new UniqueCaseNumber($request->category_id, $request->district_id, $request->thana_id, $request->court_id),
                ],
                'category_id' => 'required',
                'gr_case_no'=>[
                    'nullable',
                    'required_if:category_id,3', // validate only if category_id == 3
                    new UniqueGrCaseNumber($request->category_id, $request->district_id, $request->thana_id, $request->court_id),
                ],
                'court_id'=>'required',
                'other_side' =>['required', new EnglishOnly],
            ], [
                'district_id.required' => 'The district field is required.',
                'thana_id.required' => 'The thana field is required.',
                'client_name.required' => 'Client name is required.',
                'client_name.string' => 'Client name must be a string.',
                'client_name.min' => 'Client name must be at least 3 characters long.',
                'client_name.max' => 'Client name must not exceed 50 characters.',
                'other_side.required' => 'Other side is required.',
                'court_id.required' => 'The Court field is required.',
                'mobile_no.required' => 'Mobile No is required.',
                'mobile_no.regex' => 'The Mobile No must be exactly 11 digits.',
                'case_date.required' => 'Case date is required.',
                'case_number.required_unless' => 'Case number is required.',
                'case_number.min' => 'Case number must be at least 3 characters long.',
                'case_number.max' => 'Case number must not exceed 150 characters.',
                'case_number.regex' => 'Case number must be in the correct format (e.g., 123/456).',
                'category_id.required' => 'The Category field is required.',
                'gr_case_no.required_if' => 'GR case number is required',
            ]);


            if($validator->fails()) {
                return response([
                    'msg' => $validator->errors()->first(),
                    'status' => false
                ]);
            }

            if ($auth_user->status != 1) {
                return response([
                    'msg' => 'Your account is not activated yet. Please contact Admin Mob: 01813672677',
                    'status' => false
                ]);
            }


            $caseCount = CaseRegistration::where('user_id',$auth_user->id)->count();

            // $userPackage = UserWisePackage::where('user_id', $auth_user->id)
            //     ->where('package_status', 'active')
            //     ->latest('id')
            //     ->first();


            // $packageLimit = $userPackage ? optional($userPackage->user_package_name)->case_limit ?? 0 : 0;

            // The user's latest purchased package is always users.current_user_pkg_id,
            // because every successful payment updates this field
            // (BkashTokenizePaymentController::callback, BkashPaymentController::callback).
            // Monthly renewals update this field WITHOUT creating a new
            // user_wise_packages row, so the package must be resolved from here.
            $userPackage = Package::where('id', $auth_user->current_user_pkg_id)->first();

            // Fallback: no package found for current_user_pkg_id,
            // then use the latest active row from user_wise_packages
            if (!$userPackage) {
                $userPackage = UserWisePackage::where('user_id', $auth_user->id)
                    ->where('package_status', 'active')
                    ->latest('id')
                    ->first();

                $packageLimit = $userPackage ? $userPackage->user_package_name->case_limit ?? 0 : 0;
            } else {
                $packageLimit = $userPackage->case_limit ?? 0;
            }

            // 1st condition - Prioritize new subscriber check

            if ($caseCount >= 3 && $auth_user->new_subscriber_status == 0) {
                return response([
                    'msg' => 'To start submitting your cases. Activate your subscription now and enjoy uninterrupted access!',
                    'status' => false
                ]);
            }

            // 2nd condition - Check if user needs to upgrade the package basic

            if($auth_user->current_user_pkg_id == 1 ){ //unpackage

                if($caseCount >= 3 && empty($auth_user->current_payment_id)){
                    return response([
                        'msg' => 'Need more case submissions? Upgrade your package today and keep moving forward!',
                        'status' => false
                    ]);
                }

            }

            // Package
            if ((!$userPackage ||  $caseCount >= $packageLimit) && $auth_user->current_user_pkg_id != 1) {

                return response([
                    'msg' => 'Need more case submissions? Upgrade your package today and keep moving forward!',
                    'status' => false
                ]);
            }


            // 3nd condition - Check if user needs to upgrade the monthly package
            if($auth_user->monthly_payment_status == 0){
                return response([
                    'msg' => 'Keep your case submissions active! Complete your monthly package payment now and continue without interruption.',
                    'status' => false
                ]);

            }

            // 4nd condition - Check if user needs to upgrade the yearly subscribtion payment
            if($auth_user->yearly_payment_status == 1){
                return response([
                    'msg' => 'To continue submitting your cases. Renew your annual subscription fee today and stay ahead.',
                    'status' => false
                ]);

            }

            try{

                \DB::beginTransaction();

                $case_reg = new CaseRegistration;
                $case_reg->user_id       = $auth_user->id;
                $case_reg->district_id   = $request->district_id;
                $case_reg->thana_id      = $request->thana_id;
                $case_reg->case_number   = $request->case_number;
                $case_reg->category_id   = $request->category_id;
                $case_reg->gr_case_no    = $request->gr_case_no;
                $case_reg->case_date     = $request->case_date;
                $case_reg->client_name   = $request->client_name;
                $case_reg->other_side    = $request->other_side;
                $case_reg->mobile_no     = $request->mobile_no;
                $case_reg->payment       = $request->payment ? $request->payment : 0;
                $case_reg->court_id      = $request->court_id;
                $case_reg->remarks       = $request->remarks;
                $case_reg->save();

                \DB::commit();

                app_crud_log($auth_user->id, 'Create new case', 'mobile', $dName, $dPlatform, $dIp, $case_reg->id);

                return response([
                    'msg'=>"A new case saved successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$case_reg->id,
                        'user_id'=>$auth_user->id,
                        'district_id'=>$request->district_id,
                        'thana_id'=>$request->thana_id,
                        'case_number'=>$request->case_number,
                        'category_id'=>$request->category_id,
                        'gr_case_no'=>$request->gr_case_no,
                        'case_date'=>$request->case_date,
                        'client_name'=>$request->client_name,
                        'other_side'=>$request->other_side,
                        'mobile_no'=>$request->mobile_no,
                        'payment'=>$request->payment ? $request->payment : 0,
                        'court_id'=>$request->court_id,
                        'remarks'=>$request->remarks
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                 info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }

        }elseif($name=="update_case"){

            $validator = \Validator::make($request->all(), [
                'district_id'=>'required',
                'thana_id'=>'required',
                'client_name'=>[
                    'required',
                    'string',
                    'min:3',
                    new EnglishOnly,
                ],
                'mobile_no' => [
                    'required',
                    'regex:/^\d{11}$/',
                    new EnglishOnly,
                ],
                'case_date' => 'required',
                'case_number' => [
                    'nullable',
                    'required_unless:category_id,3', // validate only if category_id != 3
                    'min:3',
                    'max:150',
                    // 'regex:/^[0-9]+(\/[0-9]+)*$/',
                    'regex:/^\d+\/\d+$/',
                    new UniqueCaseNumber($request->category_id, $request->district_id, $request->thana_id, $request->court_id, $request->edit_id),
                ],

                'category_id' => 'required',
                'gr_case_no'=>[
                    'nullable',
                    'required_if:category_id,3', // validate only if category_id == 3
                    new UniqueGrCaseNumber($request->category_id, $request->district_id, $request->thana_id, $request->court_id, $request->edit_id),
                ],
                'other_side' =>['required', new EnglishOnly],
                'court_id' => 'required',

            ],[
                'district_id.required' => 'The district field is required.',
                'thana_id.required' => 'The thana field is required.',
                'client_name.required' => 'Client name is required.',
                'client_name.string' => 'Client name must be a string.',
                'client_name.min' => 'Client name must be at least 3 characters long.',
                'client_name.max' => 'Client name must not exceed 50 characters.',
                'other_side.required' => 'Other side is required.',
                'court_id.required' => 'The Court field is required.',
                'mobile_no.required' => 'Mobile No is required.',
                'mobile_no.regex' => 'The Mobile No must be exactly 11 digits.',
                'case_date.required' => 'Case date is required.',
                'case_number.required_unless' => 'Case number is required.',
                'case_number.min' => 'Case number must be at least 3 characters long.',
                'case_number.max' => 'Case number must not exceed 150 characters.',
                'case_number.regex' => 'Case number must be in the correct format (e.g., 123/456).',
                'category_id.required' => 'The Category field is required.',
                'gr_case_no.required_if' => 'GR case number is required',
            ]);

            if ($validator->fails()) {
                return response([
                    'msg' => $validator->errors()->first(),
                    'status' => false
                ], 422);
            }

            try{

                \DB::beginTransaction();

                $case_reg =  CaseRegistration::find($request->edit_id);
                $case_reg->district_id   = $request->district_id;
                $case_reg->thana_id      = $request->thana_id;
                $case_reg->case_number   = $request->case_number;
                $case_reg->category_id   = $request->category_id;
                $case_reg->gr_case_no    = $request->gr_case_no;
                $case_reg->case_date     = $request->case_date;
                $case_reg->client_name   = $request->client_name;
                $case_reg->other_side    = $request->other_side;
                $case_reg->mobile_no     = $request->mobile_no;
                $case_reg->payment       = $request->payment ? $request->payment : 0;
                $case_reg->court_id      = $request->court_id;
                $case_reg->remarks       = $request->remarks;
                $case_reg->update();

                $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $case_reg->id)
                        ->orderByDesc('next_date')
                        ->first();

                \DB::commit();

                app_crud_log($auth_user->id, 'Updated case', 'mobile', $dName, $dPlatform, $dIp, $case_reg->id);

                return response([
                    'msg'=>"Case updated successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$case_reg->id,
                        //'district_id'=>$request->district_id,
                        'district'=>  optional($case_reg->district)->name ?? '',
                        //'thana_id'=>$request->thana_id,
                        'thana'=> optional($case_reg->thana)->name ?? '',
                        'case_number'=>$request->case_number,
                        'category_id'=>$request->category_id,
                        'category'=> optional($case_reg->category)->case_category ?? '',
                        'gr_case_no'=>$request->gr_case_no,
                        'case_date'=>$request->case_date,
                        'next_date'=>$case_reg->next_date ? date('d-m-Y', strtotime($case_reg->next_date)) : '',
                        'client_name'=>$request->client_name,
                        'other_side'=>$request->other_side,
                        'mobile_no'=>$request->mobile_no,
                        'payment'=>$request->payment ? $request->payment : 0,
                        'court_id'=>$request->court_id,
                        'court_name'=>optional($case_reg->court)->court_name,
                        'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
                        'sms_status'=>$case_reg->sms_status,
                        'status'=>$case_reg->status,
                        'status_name'=> optional($case_reg->status_name)->name ?? '',
                        'case_details_pdf_dowload_link'=> route('case-details-download.download', ['id' => $case_reg->id]),
                        'remarks'=>$case_reg->remarks,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }

        }elseif($name=="delete_case"){

            $validator=\Validator::make($request->all(), [
                'delete_id'=>'required|integer|exists:case_registrations,id',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response([
                    'msg'=>$errors[0],
                    'status'=> false,
                ], 422);
            }

            $data = CaseRegistration::where('id', $request->delete_id)
                ->where('user_id', $auth_user->id)
                ->first();

            if($data){

                try{
                    \DB::beginTransaction();

                    app_crud_log($auth_user->id, "Delete case", 'mobile', $dName, $dPlatform, $dIp, $data->id);

                    CaseNextSchedule::where('case_registration_id',$data->id)->delete();
                    $data->delete();

                    \DB::commit();

                    return response([
                        'msg'=>'Case deleted successfully.',
                        'status'=> true,
                    ]);

                }catch(\Exception $ex){
                    \DB::rollBack();
                    info($ex->getMessage());

                    return response([
                        'msg'=>"Something went wrong.",
                        'status'=> false,
                    ]);
                }
            }else{
                return response([
                    'msg'=>'Case not found!.',
                    'status'=> false,
                ]);
            }

        }elseif($name=="delete_archived_case"){

            $validator=\Validator::make($request->all(), [
                'delete_id'=>'required|integer|exists:case_registrations,id',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response([
                    'status'=> false,
                    'msg'=>$errors[0],
                ], 422);
            }

            try{
                \DB::beginTransaction();

                $data = CaseRegistration::where('id', $request->delete_id)
                    ->where('user_id', $auth_user->id)
                    ->whereIn('status', [5, 6, 7])
                    ->first();

                if(!$data){
                    \DB::rollBack();

                    return response([
                        'status'=> false,
                        'msg'=>'Archived case not found or access denied.',
                    ], 404);
                }

                app_crud_log($auth_user->id, "Delete archived case", 'mobile', $dName, $dPlatform, $dIp, $data->id);

                CaseNextSchedule::where('case_registration_id', $data->id)->delete();
                $data->delete();

                \DB::commit();

                return response([
                    'status'=> true,
                    'msg'=>'Archived case deleted successfully.',
                ]);

            }catch(\Exception $ex){
                \DB::rollBack();
                info($ex->getMessage());

                return response([
                    'status'=> false,
                    'msg'=>"Something went wrong.",
                ]);
            }

        }elseif($name=="delete_multiple_archived_cases"){

            $validator=\Validator::make($request->all(), [
                'case_ids'=>'required|array|min:1',
                'case_ids.*'=>'required|integer',
            ], [
                'case_ids.required'=>'Please select at least one archived case to delete.',
                'case_ids.array'=>'Please select at least one archived case to delete.',
                'case_ids.min'=>'Please select at least one archived case to delete.',
                'case_ids.*.required'=>'Please select at least one archived case to delete.',
                'case_ids.*.integer'=>'Please select at least one archived case to delete.',
            ]);

            if($validator->fails()){
                return response([
                    'status'=> false,
                    'msg'=>'Please select at least one archived case to delete.',
                ], 422);
            }

            try{
                \DB::beginTransaction();

                $caseIds = array_map('intval', $request->case_ids);

                $cases = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereIn('status', [5, 6, 7])
                    ->whereIn('id', $caseIds)
                    ->get();

                if($cases->isEmpty()){
                    \DB::rollBack();

                    return response([
                        'status'=> false,
                        'msg'=>'No valid archived cases found to delete.',
                    ], 404);
                }

                $matchedIds = $cases->pluck('id')->toArray();
                $deleteCount = count($matchedIds);

                CaseNextSchedule::whereIn('case_registration_id', $matchedIds)->delete();
                CaseRegistration::whereIn('id', $matchedIds)->delete();

                app_crud_log($auth_user->id, "Delete {$deleteCount} archived cases", 'mobile', $dName, $dPlatform, $dIp, null);

                \DB::commit();

                return response([
                    'status'=> true,
                    'msg'=>"{$deleteCount} archived cases deleted successfully.",
                    'deleted_count'=>$deleteCount,
                ]);

            }catch(\Exception $ex){
                \DB::rollBack();
                info($ex->getMessage());

                return response([
                    'status'=> false,
                    'msg'=>"Something went wrong.",
                ]);
            }

        }elseif($name=="delete_all_archived_cases"){

            try{
                \DB::beginTransaction();

                $cases = CaseRegistration::where('user_id', $auth_user->id)
                    ->whereIn('status', [5, 6, 7])
                    ->get();

                if($cases->isEmpty()){
                    \DB::rollBack();

                    return response([
                        'status'=> false,
                        'msg'=>'No archived cases found to delete.',
                    ], 404);
                }

                $matchedIds = $cases->pluck('id')->toArray();
                $deleteCount = count($matchedIds);

                CaseNextSchedule::whereIn('case_registration_id', $matchedIds)->delete();
                CaseRegistration::whereIn('id', $matchedIds)->delete();

                app_crud_log($auth_user->id, "Delete all {$deleteCount} archived cases", 'mobile', $dName, $dPlatform, $dIp, null);

                \DB::commit();

                return response([
                    'status'=> true,
                    'msg'=>'All archived cases deleted successfully.',
                    'deleted_count'=>$deleteCount,
                ]);

            }catch(\Exception $ex){
                \DB::rollBack();
                info($ex->getMessage());

                return response([
                    'status'=> false,
                    'msg'=>"Something went wrong.",
                ]);
            }

        }elseif($name=="add_next_date_case"){

            $validator=\Validator::make($request->all(), [
                'next_date'=>'required',
                'fixed_for_id'=>'required',
                'status'=>'required',
                'case_document'=>'nullable|mimes:png,jpg,jpeg,csv,xlx,xls,xlsx,docx,pdf|max:20480',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            try{

                \DB::beginTransaction();

                $reqNextDate  = $carbon->parse($request->next_date)->format('Y-m-d H:i:s');

                $nextDateExists = CaseNextSchedule::where('case_registration_id', $request->case_id)->whereDate('next_date', $reqNextDate)->exists();

                if($nextDateExists){
                    return response([
                        'msg'=>"This next date already exists for this case",
                        'status' => false
                    ]);
                }

                if($auth_user->monthly_payment_status == 0){
                    return response([
                            'msg' => 'Keep your case submissions active! Complete your monthly package payment now and continue without interruption.',
                            'status' => false
                        ]);

                }

                $case_next_date =CaseRegistration::find($request->case_id);
                $case_next_date->status = $request->status;
                $case_next_date->next_date = $carbon->parse($request->next_date)->format('Y-m-d H:i:s');
                $case_next_date->update();

                $next_schedule = new CaseNextSchedule;

                $next_schedule->case_registration_id = $request->case_id;
                $next_schedule->next_date            = $carbon->parse($request->next_date)->format('Y-m-d');
                $next_schedule->status               = $request->status;
                $next_schedule->fixed_for_id         = $request->fixed_for_id;
                $next_schedule->remark               = $request->remark;
                $next_schedule->payment              = $request->payment;


                if($request->case_document instanceof \Illuminate\Http\UploadedFile){
                    $media=upload_media($request->case_document);
                    $next_schedule->document_id = $media->id;
                }
                $next_schedule->save();

                 \DB::commit();

                app_crud_log($auth_user->id, "Next date added for case no {$case_next_date->case_number}", 'mobile', $dName, $dPlatform, $dIp, $case_next_date->id);

                return response([
                    'msg'=>"Next case saved successfully.",
                    'status'=> true,
                    'data'=>[
                        //'id'=>$next_schedule->id,
                        'id'=>$request->case_id,
                        //'case_registration_id'=>$request->case_id,
                        // 'next_date'=>$carbon->parse($request->next_date)->format('Y-m-d'),
                        // 'status'=>$request->status,
                        // 'fixed_for_id'=>$request->fixed_for_id,
                        // 'remark'=>$request->remark,
                        // 'payment'=>$request->payment ? $request->payment : 0,
                        // 'document_id'=>$next_schedule->document_id,
                        'case_registration_id'=>$next_schedule->case_registration_id,
                        'district'=>  optional($case_next_date->district)->name ?? '',
                        'thana'=> optional($case_next_date->thana)->name ?? '',
                        'case_number'=>$case_next_date->case_number,
                        'category_id'=>$case_next_date->category_id,
                        'category'=> optional($case_next_date->category)->case_category ?? '',
                        'gr_case_no'=>$case_next_date->gr_case_no,
                        'case_date'=>$case_next_date->case_date,
                        'next_date'=>$case_next_date->next_date ? date('d-m-Y', strtotime($case_next_date->next_date)) : '',
                        'client_name'=>$case_next_date->client_name,
                        'other_side'=>$case_next_date->other_side,
                        'mobile_no'=>$case_next_date->mobile_no,
                        'payment'=>$case_next_date->payment ? $case_next_date->payment : 0,
                        'court_id'=>$case_next_date->court_id,
                        'court_name'=>optional($case_next_date->court)->court_name,
                        'fixed_for' => optional(optional($next_schedule)->fixed_step)->fixed_for ?? '',
                        'sms_status'=>$case_next_date->sms_status,
                        'status'=>$case_next_date->status,
                        'status_name'=> optional($case_next_date->status_name)->name ?? '',
                        'case_details_pdf_dowload_link'=> route('case-details-download.download', ['id' => $case_next_date->id]),
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }

        }elseif($name=="update_next_date_case"){

            $validator=\Validator::make($request->all(), [
                'next_date'=>'required',
                'fixed_for_id'=>'required',
                'status'=>'required',
                //'case_document'=>'nullable|mimes:png,jpg,jpeg,csv,xlx,xls,xlsx,docx,pdf|max:20480',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

             try{

                 \DB::beginTransaction();

                // if($auth_user->monthly_payment_status == 0){
                //     return response([
                //             'msg' => 'Keep your case submissions active! Complete your monthly package payment now and continue without interruption.',
                //             'status' => false
                //         ]);

                // }

                $schedule_update = CaseNextSchedule::find($request->next_id);

                $schedule_update->next_date = $carbon->parse($request->next_date)->format('Y-m-d H:i:s');
                $schedule_update->fixed_for_id = $request->fixed_for_id;
                $schedule_update->remark = $request->remark;
                $schedule_update->status = $request->status;
                $schedule_update->payment = $request->payment;

                if($request->case_document instanceof \Illuminate\Http\UploadedFile){
                    delete_media($schedule_update->document_id);
                    $media = upload_media($request->case_document);
                    $schedule_update->document_id = $media->id;
                }

                $schedule_update->update();

                $schedule = CaseNextSchedule::find($schedule_update->id);
                $case_id = $schedule->case_registration_id;

                $case_next_date =CaseRegistration::find($case_id);
                if(!empty($case_next_date)){
                    $case_next_date->status = $request->status;
                    $case_next_date->next_date = $carbon->parse($request->next_date)->format('Y-m-d H:i:s');
                    $case_next_date->update();
                }

                 \DB::commit();

                app_crud_log($auth_user->id, "Next date updated for case no{$case_next_date->case_number}", 'mobile', $dName, $dPlatform, $dIp, $case_next_date->id);

                return response([
                    'msg'=>"Next case date updated successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$schedule_update->id,
                        'next_date'=>$carbon->parse($request->next_date)->format('Y-m-d'),
                        'status'=>$request->status,
                        'fixed_for_id'=>$request->fixed_for_id,
                        'remark'=>$request->remark,
                        'payment'=>$request->payment ? $request->payment : 0,
                        'document_id'=>$schedule_update->document_id,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                 info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="add_case_category"){

            $validator=\Validator::make($request->all(), [
                'case_category'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            try{

                \DB::beginTransaction();

                if ($auth_user->status != 1) {
                    return response([
                         'msg' => 'Your account is not activated yet. Please contact Admin Mob: 01813672677',
                        'status' => false
                    ]);
                }

                $category =new CaseCategory;
                $category->case_category = $request->case_category;
                if($auth_user->user_type ==1){
                    $category->user_id = $auth_user->id;
                }

                $category->status = 1;
                $category->save();

                \DB::commit();

                return response([
                    'msg'=>"Case category saved successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$category->id,
                        'case_category'=>$request->case_category,
                        'status'=>$category->status,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }

        }elseif($name=="update_case_category"){

            $validator=\Validator::make($request->all(), [
                'case_category'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            try{

                \DB::beginTransaction();

                $category = CaseCategory::findOrFail($request->edit_id);;
                $category->case_category = $request->case_category;
                if($auth_user->user_type ==1){
                    $category->user_id = $auth_user->id;
                }
                $category->update();

                \DB::commit();

                return response([
                    'msg'=>"Case category updated successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$category->id,
                        'case_category'=>$request->case_category,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="delete_case_category"){

            try{

                \DB::beginTransaction();

                $category = CaseCategory::findOrFail($request->delete_id);
                $category->delete();

                app_crud_log($auth_user->id, 'Delete case category', 'mobile', $dName, $dPlatform, $dIp, NULL);

                \DB::commit();

                return response([
                    'msg'=>"Deleted successfully.",
                    'status'=> true,
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="update_user_profile"){
            $validator=\Validator::make($request->all(), [
                'name' => 'required|min:3',
                //'email' => 'required|email',
                'phone' => [
                    'required',
                    'regex:/^\d{11}$/'
                ],
                'licence_no' => ['nullable', new EnglishOnly],
                'district_id'=>'required',
                //'user_image' => 'nullable|mimes:jpeg,png,jpg,gif|max:1024|dimensions:min_width=100,min_height=100,max_width=500,max_height=500',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $userInfo = User::find($auth_user->id);

            if($request->user_image instanceof \Illuminate\Http\UploadedFile){
                delete_media($userInfo->media_img_id);
                $media = upload_media($request->user_image);
                $userInfo->media_img_id = $media->id;

                if(!empty($userInfo->user_image)){
                    $userInfo->user_image = NULL;
                }
            }

            $userInfo->title        = $request->title;
            $userInfo->name         = $request->name;
            $userInfo->email        = $request->email;
            $userInfo->phone        = $request->phone;
            $userInfo->address      = $request->address;
            $userInfo->district_id  = $request->district_id;
            $userInfo->licence_no   = $request->licence_no;
            $userInfo->update();


            return response([
                'msg'=>"User profile updated successfully.",
                'status'=> true,
                'data'=>[
                    'id'=>$userInfo->id,
                    'title'    => $request->title,
                    'name'    => $request->name,
                    'email'   => $request->email,
                    'phone'   => $request->phone,
                    'user_image'=>tmp_media_file($userInfo->media_img_id),
                    'address' => $request->address,
                    'district_id' => $request->district_id,
                    'licence_no' => $userInfo->licence_no,
                ]
            ]);
        }elseif($name=="change_password_send_otp"){

            try{

                // Normalize before validation so "  USER@mail.com  " still passes.
                $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

                $validator = \Validator::make($request->all(), [
                    'email'=>'required|email',
                ],[
                    'email.required' => 'The email field is required.',
                    'email.email' => 'Please enter a valid email address.',
                ]);

                if ($validator->fails()) {
                    return response([
                        'msg' => $validator->errors()->all(),
                        'status' => false
                    ]);
                }

                $email = $request->input('email');

                $user_info = User::whereRaw('LOWER(email) = ?', [$email])
                    ->where('status',1)
                    ->where('user_type',1)
                    ->first();

                if(!$user_info){
                    return response([
                        'msg'=> 'Email not found.',
                        'status'=> false
                    ]);
                }

                // Invalidate older OTPs so only the newest code works.
                EmailValidationOtp::where('email', $user_info->email)->delete();

                $random_otp = random_int(100000, 999999);

                $sav = new EmailValidationOtp;
                $sav->email = $user_info->email;
                $sav->otp = $random_otp;
                $sav->expiry = date('Y-m-d H:i:s', strtotime(' +15 minutes '));
                $sav->save();

                app_crud_log($auth_user->id, 'Send email for change password', 'mobile', $dName, $dPlatform, $dIp, NULL);

                try{
                    Mail::to(
                        $user_info->email
                    )->send(
                        new \App\Mail\MobileForgotPasswordOtp([
                            'name' => $user_info->name,
                            'email' => $user_info->email,
                            'otp' => $random_otp,
                        ])
                    );
                }catch(\Exception $ex){
                    info('Forgot password mail failed for '.$user_info->email.': '.$ex->getMessage());
                    EmailValidationOtp::where('email', $user_info->email)->where('otp', $random_otp)->delete();

                    return response([
                        'msg'=> 'Could not send the OTP email right now. Please try again later.',
                        'status'=> false
                    ]);
                }

                return response([
                    'msg'=> 'A 6 digit OTP has been sent to your email address. Please check your email.',
                    'status'=> true
                ]);

            }catch(\Exception $ex){
                info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);
            }
        }elseif($name=="change_password_verify_otp"){
             try{

                \DB::beginTransaction();

                $user = User::find($auth_user->id);

                $otp = $request->otp;


                $verify_otp = EmailValidationOtp::where('otp', $otp)
                    ->where('email',$user->email)
                    ->orderBy('id','desc')
                    ->first();


                 if (! $verify_otp || (string) $verify_otp->otp !== (string) $request->otp) {
                    return response()->json([
                        'msg' => 'Invalid OTP.',
                        'status' => false,
                    ], 401);
                }

                // Check if OTP is expired
                if (Carbon::now()->gt($verify_otp->expiry)) {
                    return response()->json([
                        'msg' => 'OTP verified successfully',
                        'status'=>true
                    ]);
                } else {
                    return response()->json([
                        'msg' => 'OTP has expired',
                        'status' => false
                    ], 403);
                }

             }catch(\Exception $ex){

                \DB::rollBack();
                 info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="user_change_password"){

            $validator=\Validator::make($request->all(), [
                'password_confirmation'=>'required',
                'password'=>[
                    'required',
                    'confirmed',
                    'min:8',
                    'regex:/[a-z]/',
                    'regex:/[A-Z]/',
                    'regex:/[0-9]/',
                    'regex:/[@$!%*#?&]/',
                ]
            ],[
                'password.required' => 'Password field is required.',
                'regex' => 'The :attribute must contain at least one lowercase, uppercase, digit and special character.'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }


            $user = User::find($auth_user->id);


            app_crud_log($auth_user->id, 'Change Password', 'mobile', $dName, $dPlatform, $dIp, NULL);

            // Send the OTP to the user's registered email address
            try {

                $user->password = Hash::make($request->password);
                $user->save();

                EmailValidationOtp::where('email', $user->email)->delete();

                return response([
                    'msg'=> 'Password reset successfully. You can now log in with your new password.',
                    'status'=> true,
                    'data'=> [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                    ],
                ]);
            } catch (\Exception $mailEx) {
                info('Change password failed: ' . $mailEx->getMessage());
            }

            // $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
            // $phone = $user->phone;

            // $message = "Sir, Your change password OTP is " . $random_otp . ". Please do not share this OTP with anyone. xUULHnwuDDb";

            // $url = "http://api.greenweb.com.bd/api.php?json";
            // $data= array(
            //     'to'=>"$phone",
            //     'message'=>"$message",
            //     'token'=>"$token"
            // );

            // $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL,$url);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            // curl_setopt($ch, CURLOPT_ENCODING, '');
            // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // $smsresult = curl_exec($ch);

            // $userInfo = User::find($auth_user->id);
            // $userInfo->password = Hash::make($request->password);
            // $userInfo->update();

            // return response([
            //     'msg'=>"Please verify your mobile OTP no",
            //     'status'=> true,
            //     'data'=>[
            //         'id'=>$user->id,
            //         'password' => $request->password,
            //         'otp'=>$random_otp
            //     ]
            // ]);

        }elseif($name=="create_support_token"){

            try{

                \DB::beginTransaction();

                $validator=\Validator::make($request->all(), [
                    'token' => 'required'
                ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }

                $year = date('Y');
                $month = date('n'); // 1 to 12 without leading 0
                $prefix = substr($year, -2) . $month;

                $last = SupportToken::where('token_no', 'like', 'ST' . $prefix . '%')
                    ->orderBy('id', 'desc')
                    ->first();

                $lastNumber = $last ? (int)substr($last->token_no, 6) : 0;

                $nextNumber = $lastNumber + 1;
                $formattedToken = 'ST' . $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                $tokenData =  new SupportToken;
                $tokenData->user_id = $auth_user->id;
                $tokenData->token_no = $formattedToken;
                $tokenData->token = $request->token;
                if($request->attatchment_file instanceof \Illuminate\Http\UploadedFile){
                    $media = upload_media($request->attatchment_file);
                    $tokenData->attatchment_id = $media->id;
                }

                $tokenData->save();

                \DB::commit();

                // FCM: notify advdiary_admin (admin_support topic) when a CLIENT creates a ticket
                if ((int)($auth_user->user_type ?? 0) === 1) {
                    try {
                        app(\App\Services\FcmNotificationService::class)->sendToTopic(
                            'admin_support',
                            'New Support Message',
                            \Illuminate\Support\Str::limit((string) $tokenData->token, 100),
                            [
                                'type'   => 'support_message',
                                'route'  => 'COMMENTS',
                                'id'     => (string) $tokenData->id,
                                'sender' => 'client',
                            ]
                        );
                    } catch (\Throwable $e) {
                        \Log::warning('FCM admin_support topic push failed', ['error' => $e->getMessage()]);
                    }
                }

                return response([
                    'msg'=>"Token create successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$tokenData->id,
                        'user_id'=>$tokenData->user_id,
                        'token_no'=>$tokenData->token_no,
                        'token'=>$tokenData->token,
                        'attatchment_id'=>$tokenData->attatchment_id,
                        'download_url'=> $tokenData->attatchment_id ? route('api-support-token.download_media', ['id' => $tokenData->attatchment_id, 'suffix' => ''], true)
                            : null,
                        'created_at'=>$tokenData->created_at,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }

        }elseif($name=="add_court"){

            $validator=\Validator::make($request->all(), [
                // 'court_name'=>['required', new EnglishOnly],
                'court_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            try{

                \DB::beginTransaction();

                $court =new CourtDetail;
                $court->court_name = $request->court_name;
                $court->location = $request->location;
                $court->user_id = $auth_user->id;
                $court->status = 1;
                $court->save();

                \DB::commit();

                return response([
                    'msg'=>"Court name saved successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$court->id,
                        'court_name'=>$court->court_name,
                        'location'=>$court->location,
                        'user_id'=>$court->user_id,
                        'status'=>$court->status,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="update_court"){

            $validator=\Validator::make($request->all(), [
                // 'court_name'=>['required', new EnglishOnly],
                'court_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            try{

                \DB::beginTransaction();

                $court = CourtDetail::find($request->id);
                $court->court_name = $request->court_name;
                $court->location = $request->location;
                $court->update();

                \DB::commit();

                return response([
                    'msg'=>"Court name updated successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$court->id,
                        'court_name'=>$court->court_name,
                        'location'=>$court->location,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="delete_court"){

            try{

                \DB::beginTransaction();

                $court = CourtDetail::findOrFail($request->delete_id);
                if($court){
                    $court->delete();
                }

                \DB::commit();

                return response([
                    'msg'=>"Deleted successfully.",
                    'status'=> true,
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="add_fixed_for"){

            $validator=\Validator::make($request->all(), [
                'fixed_for'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            try{

                \DB::beginTransaction();

                $fixed =new FixedForStep;
                $fixed->fixed_for = $request->fixed_for;
                //$fixed->user_id = $auth_user->id;
                if($auth_user->user_type == 1){
                    $fixed->user_id = $auth_user->id;
                }
                $fixed->status = 1;
                $fixed->save();

                \DB::commit();

                return response([
                    'msg'=>"Fixed For saved successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$fixed->id,
                        'fixed_for'=>$fixed->fixed_for,
                        'user_id'=>$fixed->user_id,
                        'status'=>$fixed->status,
                    ]
                ]);

            }catch(\Exception $ex){
                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);
            }
        }elseif($name=="update_fixed_for"){

            $validator=\Validator::make($request->all(), [
                'fixed_for'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            try{

                \DB::beginTransaction();

                $fixed =  FixedForStep::find($request->id);
                $fixed->fixed_for = $request->fixed_for;
                $fixed->update();

                \DB::commit();

                return response([
                    'msg'=>"Fixed For update successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$fixed->id,
                        'fixed_for'=>$fixed->fixed_for,
                    ]
                ]);

            }catch(\Exception $ex){
                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);
            }
        }elseif($name=="delete_fixed_for"){

            try{

                \DB::beginTransaction();

                $fixed_for = FixedForStep::findOrFail($request->delete_id);
                if($fixed_for){
                    $fixed_for->delete();
                }

                app_crud_log($auth_user->id, 'Delete fixed for', 'mobile', $dName, $dPlatform, $dIp, NULL);

                \DB::commit();

                return response([
                    'msg'=>"Deleted successfully.",
                    'status'=> true,
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="sms_status_change"){

            try{

                \DB::beginTransaction();

                $sms = CaseRegistration::find($request->id);
                $sms->sms_status = $request->sms_status;
                $sms->update();

                \DB::commit();

                return response([
                    'msg'=>"SMS status changed successfully.",
                    'status'=> true,
                    'data'=>$sms
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);
            }
        }elseif($name=="token_read_at_update"){
            try{

                \DB::beginTransaction();

                $field = $auth_user->user_type == 1 ? 'admin_read_at' : 'client_read_at';
                $type  = $auth_user->user_type == 1 ? 'admin' : 'client';

                $commentUpdate = SupportTokenComment::where('token_id', $request->token_id)
                    ->where('type', $type)
                    ->whereNull($field)
                    ->update([$field => Carbon::now()->toDateTimeString()]);

                \DB::commit();

                return response([
                    'msg'=>"Support token details retrieved successfully",
                    'status'=> true,
                    'data'=>$commentUpdate
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>$ex->getMessage(),
                    'status'=> false
                ]);
            }

        }elseif($name=="add_support_token_comment"){

            $validator=\Validator::make($request->all(), [
                'token_comment' => 'required'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            try{

                \DB::beginTransaction();

                $tokenData =  new SupportTokenComment;
                $tokenData->token_id = $request->token_id;
                $tokenData->token_comment = $request->token_comment;
                if($request->attatchment_file instanceof \Illuminate\Http\UploadedFile){
                    $media = upload_media($request->attatchment_file);
                    $tokenData->attatchment_id = $media->id;
                }

                if($auth_user->user_type == 1){
                    $tokenData->type = 'client';
                }else{
                    $tokenData->type = 'admin';
                }

                $tokenData->save();

                \DB::commit();

                // FCM: admin reply -> ticket owner; client comment -> advdiary_admin (admin_support topic)
                try {
                    $ticket = \App\Models\SupportToken::find($tokenData->token_id);
                    if ($ticket) {
                        if ((string) $tokenData->type === 'admin') {
                            app(\App\Services\FcmNotificationService::class)->sendToUser(
                                (int) $ticket->user_id,
                                'Support Reply',
                                \Illuminate\Support\Str::limit((string) $tokenData->token_comment, 100),
                                [
                                    'type'   => 'support_message',
                                    'route'  => 'COMMENTS',
                                    'id'     => (string) $ticket->id,
                                    'sender' => 'admin',
                                ]
                            );
                        } else {
                            app(\App\Services\FcmNotificationService::class)->sendToTopic(
                                'admin_support',
                                'New Support Message',
                                \Illuminate\Support\Str::limit((string) $tokenData->token_comment, 100),
                                [
                                    'type'   => 'support_message',
                                    'route'  => 'COMMENTS',
                                    'id'     => (string) $ticket->id,
                                    'sender' => 'client',
                                ]
                            );
                        }
                    }
                } catch (\Throwable $e) {
                    \Log::warning('FCM support message push failed', ['error' => $e->getMessage()]);
                }

                return response([
                    'msg'=>"Token comment saved successfully",
                    'status'=> true,
                    'data'=> $tokenData
                ]);

            }catch(\Exception $ex){
                \DB::rollBack();
                return response([
                    'msg'=>$ex->getMessage(),
                    'status'=> false
                ]);
            }

        }elseif($name=="create_notes"){

            try{

                \DB::beginTransaction();

                $validator=\Validator::make($request->all(), [
                    'title' => 'required',
                    'description' => 'required'
                ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }


                $note =  new Note;
                $note->user_id = $auth_user->id;
                $note->title = $request->title;
                $note->description = $request->description;
                $note->save();

                \DB::commit();

                return response([
                    'msg'=>"Note create successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$note->id,
                        'user_id'=>$note->user_id,
                        'title'=>$note->title,
                        'description'=>$note->description,
                        'created_at'=>$note->created_at,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>info($ex->getMessage()),
                    'status'=> false
                ]);

            }

        }elseif($name=="update_notes"){

            try{

                \DB::beginTransaction();

                $validator=\Validator::make($request->all(), [
                    'title' => 'required',
                    'description' => 'required'
                ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }


                $note =  Note::find($request->id);
                $note->user_id = $auth_user->id;
                $note->title = $request->title;
                $note->description = $request->description;
                $note->update();

                \DB::commit();

                return response([
                    'msg'=>"Note update successfully.",
                    'status'=> true,
                    'data'=>[
                        'id'=>$note->id,
                        'user_id'=>$note->user_id,
                        'title'=>$note->title,
                        'description'=>$note->description,
                        'updated_at'=>$note->updated_at,
                    ]
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }

        }elseif($name=="delete_notes"){

            try{

                \DB::beginTransaction();

                $note = Note::findOrFail($request->delete_id);
                if($note){
                    $note->delete();
                }

                \DB::commit();

                return response([
                    'msg'=>"Note Deleted successfully.",
                    'status'=> true,
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="sp_advocate_delete_v2"){
            try{

                \DB::beginTransaction();

                $advocate = User::findOrFail($request->delete_id);

                // Get case IDs of this advocate
                $caseIds = CaseRegistration::where('user_id', $advocate->id)->pluck('id');

                // Delete next schedules first
                CaseNextSchedule::whereIn('case_registration_id', $caseIds)->delete();

                // Delete cases
                CaseRegistration::where('user_id', $advocate->id)->delete();

                // Delete payments
                Payment::where('user_id', $advocate->id)->delete();

                // Delete Category
                CaseCategory::where('user_id', $advocate->id)->delete();

                // Delete Fixed
                FixedForStep::where('user_id', $advocate->id)->delete();

                // Delete package
                UserWisePackage::where('user_id', $advocate->id)->delete();

                // Delete package
                UserFeedback::where('user_id', $advocate->id)->delete();

                // Delete Log
                CrudLog::where('user_id', $advocate->id)->delete();

                // Delete Token
                $tokenIds = SupportToken::where('user_id', $advocate->id)->pluck('id');

                SupportTokenComment::whereIn('token_id', $tokenIds)->delete();

                SupportToken::where('user_id', $advocate->id)->delete();

                // Delete Court
                CourtDetail::where('user_id', $advocate->id)->delete();

                // Finally delete advocate
                $advocate->delete();

                \DB::commit();

                return response([
                    'msg'=>"Advocate Deleted successfully.",
                    'status'=> true,
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="sp_approved_status_v2"){

            try{

                \DB::beginTransaction();

                $advocateData = User::find($request->id);
                $advocateData->status = $request->status;// 1= Approved
                $advocateData->update();

                \DB::commit();

                return response([
                    'msg'=>"Approved status update successfully.",
                    'status'=> true,
                    'data'=>$advocateData
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);
            }
        }elseif($name=="sp_add_user_feedback_v2"){
            try{

                \DB::beginTransaction();

                $validator=\Validator::make($request->all(), [
                    'feedback' => 'required',
                ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }

                $user_feedback = new UserFeedback;
                $user_feedback->feedback = $request->feedback;
                $user_feedback->user_id = $request->user_id;
                $user_feedback->save();

                \DB::commit();

                return response([
                    'msg'=>"Feedback saved successfully.",
                    'status'=> true,
                    'data'=>$user_feedback
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="sp_update_user_feedback_v2"){
            try{

                \DB::beginTransaction();

                $validator=\Validator::make($request->all(), [
                    'feedback' => 'required',
                ]);

                if($validator->fails()){
                    $errors=$validator->errors()->all();
                    return response(['msg'=>$errors[0]], 422);
                }

                $user_feedback = UserFeedback::find($request->edit_id);
                $user_feedback->feedback = $request->feedback;
                $user_feedback->update();

                \DB::commit();

                return response([
                    'msg'=>"Feedback updated successfully.",
                    'status'=> true,
                    'data'=>$user_feedback
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }elseif($name=="sp_delete_user_feedback_v2"){
            try{

                \DB::beginTransaction();

                $user_feedback = UserFeedback::find($request->delete_id);
                if($user_feedback){
                    $user_feedback->delete();
                }

                \DB::commit();

                return response([
                    'msg'=>"Feedback deleted successfully.",
                    'status'=> true,
                ]);

            }catch(\Exception $ex){
                \DB::rollBack();
                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);
            }
        }elseif($name=="sp_client_updated"){
            try{

                \DB::beginTransaction();

                $user = User::find($request->id);
                //$user->status       = $request->status;
                $user->title        = $request->title;
                $user->name         = $request->name;
                $user->phone         = $request->phone;
                $user->email        = $request->email;
                $user->category_id  = $request->category_id;
                $user->district_id  = $request->district_id;
                $user->address      = $request->address;
                $user->user_type    = 1;
                $user->ref_user     = $request->ref_user ? $request->ref_user :  $auth_user->id;
                $user->update();

                \DB::commit();

                return response([
                    'msg'=>"Client updated successfully.",
                    'status'=> true,
                    'data'=> $user
                ]);

            }catch(\Exception $ex){

                \DB::rollBack();
                // info($ex->getMessage());

                return response([
                    'msg'=>"Something went wrong.",
                    'status'=> false
                ]);

            }
        }

        return response(['msg'=>'Name argument not specified.'], 403);

    }

}
