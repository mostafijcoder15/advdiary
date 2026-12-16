<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Helpers\ApiTokenManager;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\User;
use App\Models\UserWisePackage;
use App\Models\CaseNextSchedule;
use App\Models\CaseRegistration;
use App\Models\Package;
use App\Models\SupportToken;
use App\Models\SupportTokenComment;
use PDF;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CaseExport;



class ApiDownloadController extends Controller{

    protected $auth_user;
    protected $carbon;

    public function __construct()
    {
        $atm = ApiTokenManager::init();
        $this->auth_user = $atm->user();
        $this->carbon = new Carbon;
    }


    public function caseListDownload(Request $request){
        try {
            $client = $this->auth_user;
            $case_infos = CaseRegistration::where('user_id', $this->auth_user->id)
                ->latest()->orderBy('id', 'ASC');

            if ($request->search_text) {
                $text = $request->search_text;
                $case_infos->where(function($q) use ($text) {
                    $q->where('case_number', $text)
                    ->orWhere('client_name', 'like', '%'. $text .'%')
                    ->orWhere('mobile_no',  $text);
                    //->orWhere('cort_name', 'like', '%'. $text .'%');
                });
            }

            if ($request->category_id) {
                $case_infos->where('category_id', $request->category_id);
            }

            if ($request->status_id) {
                $case_infos->where('status', $request->status_id);
            }

            if ($request->from && $request->to) {
                $from = date('Y-m-d', strtotime($request->from));
                $to = date('Y-m-d', strtotime($request->to));
                $case_infos->whereBetween('next_date', [$from, $to]);
            }

            $case_infos = $case_infos->with(['category','status_name'])->get();

            // Check if data is available
            if ($case_infos->isEmpty()) {
                return response()->json(['msg' => 'No cases found'], 400);
            }

            // 2. Render Blade view to HTML
            $html = view('admin.pdf_viewer.pdf_client_case_list', compact('case_infos','client'))->render();

            // 3. Load custom fonts
            $defaultConfig = (new ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];

            $defaultFontConfig = (new FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'] + config('mpdf_font');

            // 4. Create Mpdf instance
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'L', // <-- Change this from 'P' (Portrait) to 'L' (Landscape)
                'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
                'fontdata' => $fontData,
                'default_font' => 'FreeSerif',
            ]);

            // 5. Generate and return PDF
            $mpdf->WriteHTML($html);
            return response($mpdf->Output('client_case_list.pdf', 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="client_case_list.pdf"');

            // $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_case_list', compact('case_infos'))
            //     ->setPaper('A4', 'landscape');

            //return $pdf->download('client_case_list.pdf');

        } catch (\Throwable $e) {
            // Log the error with detailed info
            \Log::error('PDF Generation Error in caseListDownload', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return a response to the user
            return response()->json([
                'msg' => 'Something went wrong while generating the PDF.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function caseDetailsDownload($id){

        $datas = CaseRegistration::with([
            'next_case','next_case.status_name','complainant_info','second_complainant_info','third_complainant_info','secretary_info','client'
        ])->where('id',$id)->get();

        if ($datas->isEmpty()) {
            return response()->json(['msg' => 'No cases details found'], 400);
        }

        $lastNextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $id)
                        ->orderByDesc('next_date')
                        ->first();

        $data =[
            'datas' => $datas,
            'lastNextDateCase' => $lastNextDateCase,
        ];

        // 2. Render Blade view to HTML
        $html = view('admin.pdf_viewer.pdf_client_report', $data)->render();

        // 3. Load custom fonts
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'] + config('mpdf_font');

        // 4. Create Mpdf instance
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
            'fontdata' => $fontData,
            'default_font' => 'FreeSerif',
        ]);

        // 5. Generate and return PDF
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('client_report.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="client_report.pdf"');

        // view()->share('datas',$datas);
        // $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_report');
        // return $pdf->download('client_report.pdf');
    }


    public function courtReportDownload(Request $request){

        $client = $this->auth_user;

        $case_infos = CaseRegistration::where('user_id',$this->auth_user->id)->latest();

            if($request->court_id){
                $case_infos->where('court_id',$request->court_id);
            }
            if($request->category_id){
                $case_infos->where('category_id',$request->category_id);
            }
            if($request->status_id !=0){
                $case_infos->where('status',$request->status_id);
            }

            $case_infos = $case_infos->get();

            if ($case_infos->isEmpty()) {
                return response()->json(['msg' => 'No cases found'], 400);
            }

            // 2. Render Blade view to HTML
            $html = view('admin.pdf_viewer.pdf_court_report', compact('case_infos','client'))->render();

            // 3. Load custom fonts
            $defaultConfig = (new ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];

            $defaultFontConfig = (new FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'] + config('mpdf_font');

            // 4. Create Mpdf instance
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'L', // <-- Change this from 'P' (Portrait) to 'L' (Landscape)
                'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
                'fontdata' => $fontData,
                'default_font' => 'FreeSerif',
            ]);

            // 5. Generate and return PDF
            $mpdf->WriteHTML($html);
            return response($mpdf->Output('court_report.pdf', 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="court_report.pdf"');

            // view()->share('case_infos',$case_infos);
            // $pdf = PDF::loadView('admin.pdf_viewer.pdf_court_report');
            // $pdf->setPaper('A4', 'landscape');
            // return $pdf->download('court_report.pdf');
    }


    public function apiNextCaseDownloadMedia($id, $suffix=NULL){

        $documentExists = CaseNextSchedule::where('document_id',$id)->exists();

        if (!$documentExists) {
            return response()->json(['msg' => 'Document not found'], 400);
        }

        $fileData = get_media_data($id, $suffix);

        if (!$fileData) {
            return response()->json(['msg' => 'File not found'], 404);
        }

        return response()->json([
            'status' => true,
            'file'   => $fileData
        ]);

        // return download_media($id, $suffix);
   }

   public function apiSupportTokenDownloadMedia($id, $suffix=NULL){
        $documentExists = SupportToken::where('attatchment_id',$id)->exists();

        if (!$documentExists) {
            return response()->json(['msg' => 'Document not found'], 400);
        }

        $fileData = get_media_data($id, $suffix);

        if (!$fileData) {
            return response()->json(['msg' => 'File not found'], 404);
        }

        return response()->json([
            'status' => true,
            'file'   => $fileData
        ]);

        // return download_media($id, $suffix);
   }

    public function apiSupportTokenCommentDownloadMedia($id, $suffix=NULL){
        $documentExists = SupportTokenComment::where('attatchment_id',$id)->exists();

        if (!$documentExists) {
            return response()->json(['msg' => 'Document not found'], 400);
        }

        $fileData = get_media_data($id, $suffix);

        if (!$fileData) {
            return response()->json(['msg' => 'File not found'], 404);
        }

        return response()->json([
            'status' => true,
            'file'   => $fileData
        ]);

        // return download_media($id, $suffix);
    }



    public function upcomingCaseDownload(Request $request){

        $carbon = new \Carbon\Carbon;
        $today = $carbon->today();
        $client = $this->auth_user;

        $startDate = $today->copy()->addDay();      // tomorrow
        $endDate   = $today->copy()->addDays(7);    // 7th day from today

        $upcomming_case_list = CaseRegistration::where('user_id', $this->auth_user->id)
            ->whereBetween('next_date', [$startDate, $endDate])
            ->orderBy('next_date', 'asc')
            ->get();

        // 2. Render Blade view to HTML
        $html = view('admin.pdf_viewer.upcoming_cases_print', compact('upcomming_case_list','client'))->render();

        // 3. Load custom fonts
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'] + config('mpdf_font');

        // 4. Create Mpdf instance
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P', // <-- Change this from 'P' (Portrait) to 'L' (Landscape)
            'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
            'fontdata' => $fontData,
            'default_font' => 'FreeSerif',
        ]);

        // 5. Generate and return PDF
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('upcoming_cases_list.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="upcoming_cases_list.pdf"');

    }



    public function todayCaseListDownload(Request $request){

        $carbon = new \Carbon\Carbon;
        $today = $carbon->today();
        $client = $this->auth_user;

        $today_cases = CaseRegistration::where('user_id', $this->auth_user->id)
            ->whereDate('next_date', $today)
            ->orderBy('next_date','asc')
            ->get();


        // 2. Render Blade view to HTML
        $html = view('admin.pdf_viewer.today_cases_print', compact('today_cases','client'))->render();

        // 3. Load custom fonts
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'] + config('mpdf_font');

        // 4. Create Mpdf instance
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P', // <-- Change this from 'P' (Portrait) to 'L' (Landscape)
            'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
            'fontdata' => $fontData,
            'default_font' => 'FreeSerif',
        ]);

        // 5. Generate and return PDF
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('today_cases_list.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="today_cases_list.pdf"');
    }


    public function pendingNextCaseDownload(Request $request){

        $carbon = new \Carbon\Carbon;
        $today = $carbon->today();

        $client = $this->auth_user;

        $total_pending_next_date = CaseRegistration::where('user_id', $this->auth_user->id)
            ->whereNotIn('status', [5,6,7])
            ->whereDate('next_date', '<', $today)
            ->orderBy('next_date','asc')
            ->get();


        // 2. Render Blade view to HTML
        $html = view('admin.pdf_viewer.pending_cases_print', compact('total_pending_next_date','client'))->render();

        // 3. Load custom fonts
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'] + config('mpdf_font');

        // 4. Create Mpdf instance
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P', // <-- Change this from 'P' (Portrait) to 'L' (Landscape)
            'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
            'fontdata' => $fontData,
            'default_font' => 'FreeSerif',
        ]);

        // 5. Generate and return PDF
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('pending_next_cases_list.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="pending_next_cases_list.pdf"');
    }

    public function caseListDownloadExcel(Request $request){


        $query = CaseRegistration::where('user_id', $this->auth_user->id)
            ->with(['category', 'status_name', 'court'])
            ->orderBy('id', 'ASC');

        // === Filters ===
        if ($request->search_text) {
            $text = $request->search_text;
            $query->where(function ($q) use ($text) {
                $q->where('case_number', $text)
                    ->orWhere('client_name', 'like', '%' . $text . '%')
                    ->orWhere('mobile_no', $text);
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->status_id) {
            $query->where('status', $request->status_id);
        }

        if ($request->from && $request->to) {
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $query->whereBetween('next_date', [$from, $to]);
        }

        $cases = $query->get();

        $caseList = $cases->map(function ($row) {

            $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                ->orderByDesc('next_date')
                ->first();


            return [
                'category'=>$row->category->case_category ?? 'No Category',
                'gr_case_no'=>$row->gr_case_no,
                'district'=>$row->district->name ?? '',
                'thana'=> $row->thana->name ?? '',
                'case_number'=>$row->case_number,
                'case_date'=>$row->case_date,
                'client_name'=>$row->client_name,
                'other_side'=>$row->other_side,
                'court_name'=>$row->court->court_name ?? '',
                'mobile_no'=>$row->mobile_no,
                'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                'status_name'=> $row->status_name->name ?? 'No Status',
                'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
            ];

        });

        return Excel::download(new CaseExport($caseList), 'cases.xlsx');
    }


    public function archivedCaseListDownloadExcel(Request $request){


        $query = CaseRegistration::where('user_id', $this->auth_user->id)
            ->with(['category', 'status_name', 'court'])
            ->whereIn('status', [5, 6, 7])
            ->orderBy('id', 'ASC');

        // === Filters ===
        if ($request->search_text) {
            $text = $request->search_text;
            $query->where(function ($q) use ($text) {
                $q->where('case_number', $text)
                    ->orWhere('client_name', 'like', '%' . $text . '%')
                    ->orWhere('mobile_no', $text);
            });
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->status_id) {
            $query->where('status', $request->status_id);
        }

        if ($request->from && $request->to) {
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $query->whereBetween('next_date', [$from, $to]);
        }

        $cases = $query->get();

        $caseList = $cases->map(function ($row) {

            $nextDateCase = CaseNextSchedule::with('fixed_step')->where('case_registration_id', $row->id)
                ->orderByDesc('next_date')
                ->first();


            return [
                'category'=>$row->category->case_category ?? 'No Category',
                'gr_case_no'=>$row->gr_case_no,
                'district'=>$row->district->name ?? '',
                'thana'=> $row->thana->name ?? '',
                'case_number'=>$row->case_number,
                'case_date'=>$row->case_date,
                'client_name'=>$row->client_name,
                'other_side'=>$row->other_side,
                'court_name'=>$row->court->court_name ?? '',
                'mobile_no'=>$row->mobile_no,
                'next_date'=>$row->next_date ? date('d-m-Y', strtotime($row->next_date)) : '',
                'status_name'=> $row->status_name->name ?? 'No Status',
                'fixed_for' => optional(optional($nextDateCase)->fixed_step)->fixed_for ?? '',
            ];

        });

        return Excel::download(new CaseExport($caseList), 'archived_case_list.xlsx');
    }


    public function archivedCaseListDownload(Request $request){
        try {

            $client = $this->auth_user;

            $case_infos = CaseRegistration::where('user_id', $this->auth_user->id)
                ->whereIn('status', [5, 6, 7])
                ->latest()
                ->orderBy('id', 'ASC');

            if ($request->search_text) {
                $text = $request->search_text;
                $case_infos->where(function($q) use ($text) {
                    $q->where('case_number', $text)
                    ->orWhere('client_name', 'like', '%'. $text .'%')
                    ->orWhere('mobile_no',  $text);
                });
            }

            if ($request->category_id) {
                $case_infos->where('category_id', $request->category_id);
            }

            if ($request->status_id) {
                $case_infos->where('status', $request->status_id);
            }

            if ($request->from && $request->to) {
                $from = date('Y-m-d', strtotime($request->from));
                $to = date('Y-m-d', strtotime($request->to));
                $case_infos->whereBetween('next_date', [$from, $to]);
            }

            $case_infos = $case_infos->with(['category','status_name'])->get();

            // Check if data is available
            if ($case_infos->isEmpty()) {
                return response()->json(['msg' => 'No cases found'], 400);
            }

            // 2. Render Blade view to HTML
            $html = view('admin.pdf_viewer.pdf_client_case_list', compact('case_infos','client'))->render();

            // 3. Load custom fonts
            $defaultConfig = (new ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];

            $defaultFontConfig = (new FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'] + config('mpdf_font');

            // 4. Create Mpdf instance
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'L', // <-- Change this from 'P' (Portrait) to 'L' (Landscape)
                'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
                'fontdata' => $fontData,
                'default_font' => 'FreeSerif',
            ]);

            // 5. Generate and return PDF
            $mpdf->WriteHTML($html);
            return response($mpdf->Output('archived_case_list.pdf', 'S'), 200)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="archived_case_list.pdf"');


        } catch (\Throwable $e) {
            // Log the error with detailed info
            \Log::error('PDF Generation Error in caseListDownload', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return a response to the user
            return response()->json([
                'msg' => 'Something went wrong while generating the PDF.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * API: Case Filtering Report PDF Download
     * Query params (optional): mobile_no, case_no
     */
    public function caseFilteringReportDownload(Request $request){
        try {
            $client = $this->auth_user;

            $case_infos = CaseRegistration::latest();

            if($request->mobile_no) {
                $case_infos->where('mobile_no', $request->mobile_no);
            }

            if($request->case_no){
                $case_infos->where('case_number', $request->case_no);
            }

            $case_infos = $case_infos->with(['category','status_name','court','client'])->get();

            // Check if data is available
            if ($case_infos->isEmpty()) {
                return response()->json(['msg' => 'No cases found'], 400);
            }

            // 2. Render Blade view to HTML
            $html = view('admin.pdf_viewer.case_filtering_report', compact('case_infos','client'))->render();

            // 3. Load custom fonts
            $defaultConfig = (new ConfigVariables())->getDefaults();
            $fontDirs = $defaultConfig['fontDir'];

            $defaultFontConfig = (new FontVariables())->getDefaults();
            $fontData = $defaultFontConfig['fontdata'] + config('mpdf_font');

            // 4. Create Mpdf instance
            $mpdf = new Mpdf([
                'mode' => 'utf-8',
                'format' => 'A4',
                'orientation' => 'L', // landscape
                'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
                'fontdata' => $fontData,
                'default_font' => 'FreeSerif',
            ]);

            // 5. Generate and return PDF
            $mpdf->WriteHTML($html);
            return response($mpdf->Output('case_filtering_report.pdf', 'S'), 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'attachment; filename="case_filtering_report.pdf"');

        } catch (\Throwable $e) {
            // Log the error with detailed info
            \Log::error('PDF Generation Error in caseFilteringReportDownload', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return a response to the user
            return response()->json([
                'msg' => 'Something went wrong while generating the PDF.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
