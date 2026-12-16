<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use DB;
use Yajra\DataTables\DataTables;
use App\Models\CaseRegistration;
use App\Models\CaseNextSchedule;
// use PDF;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

class DateRangeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function index(Request $request)
    {
        $user_id = Auth()->user()->id;
        if(request()->ajax()) {

            if(!empty($request->from_date)) {
                $data = CaseRegistration::with(['category'])->latest()->where('user_id',$user_id)
                    ->whereBetween('next_date', array($request->from_date, $request->to_date))
                    ->get();

            } else {

                $data = CaseRegistration::with(['category'])->latest()->where('user_id',$user_id)->get();

            }

            // $alldata =  datatables()->of($data)->make(true);
            $alldata =  DataTables::of($data)->addIndexColumn()
            ->addColumn('action', function ($row) {

                $btn = '<a href="'. route('case.edit', $row->id) .'" class="btn btn-info btn-sm" title="Edit Case" style="margin-bottom:3px;"> <i class="fa fa-edit"></i> </a> &nbsp';
                $btn .= '<a href="'.route('case.delete',$row->id).'" class="btn btn-danger btn-sm" id="delete" style="margin-bottom:3px;" title="Delete Case"> <i class="fa fa-trash"></i> </a> &nbsp';
                if($row->status == "Stay" || $row->status == "Pending" ){
                $btn .= ' <a href="'.route('case.next_date',$row->id).'" class="btn btn-success btn-sm" title="Next Date" style="margin-bottom:3px;"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                    <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                    </svg>
                </a>&nbsp';
                }else {
                    $btn .= ' <a href="'.route('case.next_date',$row->id).'" class="btn btn-success btn-sm disabled-link" title="Next Date" style="margin-bottom:3px;"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                        <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"/>
                        </svg>
                    </a>&nbsp &nbsp';
                }
                $btn .= ' <a href="'.route('case.details',$row->id).'" class="btn btn-primary btn-sm"  title="Details" > <i class="fa fa-info-circle" aria-hidden="true"></i>
                </a>';
                $btn .= '<a href="'. route('clientreportpdf.download', $row->id) .'" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" style="margin-top:0px;margin-left:7px" title="PDF"> <i class="fa fa-download"></i> </a> &nbsp';
                return $btn;
            })->rawColumns(['action'])->make(true);
            return $alldata;
        }

        // if ($request->ajax()) {
        //     $users = User::where('user_id', Auth()->id())->get();
        //     $allData  = DataTables::of($users)->addIndexColumn()
        //         ->addColumn('action', function ($row) {
        //             $btn = '<a href="javascript:void(0)" data-toggle="tooltip" data-id="' . $row->id . '" data-orginal-title="Edit" class="edit btn btn-primary btn-sm editUser">Edit</a> &nbsp';
        //             $btn .= '<a href="javascript:void(0)" data-toggle="tooltip" data-id="' . $row->id . '" data-original-title="Delete" class="delete btn btn-danger btn-sm deleteUser">Delete</a>';
        //             return $btn;
        //         })->rawColumns(['action'])->make(true);
        //     return $allData;
        // }
        // return view('admin.index');


        // return view('daterange');
        return view('admin.case.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function cortReport(Request $request)
    {
        // return $request->complainant;
        // $user_ref_id = Auth()->user()->id;
        if(request()->ajax()) {
             if(!empty($request->cort_name)) {
                    $keyword = $request->cort_name;
                 $data = CaseRegistration::latest()->where('cort_name',$request->cort_name)
                     ->get();

             } else {

                 $data = null;

             }

             // $alldata =  datatables()->of($data)->make(true);
             $alldata =  DataTables::of($data)->addIndexColumn()
             ->addColumn('action', function ($row) {

                //  $btn = '<a href="'. route('cortreportpdf.download', $row->cort_name) .'" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" title="PDF"> <i class="fa fa-download"></i> </a> &nbsp';


                //  return $btn;
             })->rawColumns(['action'])->make(true);
             return $alldata;
         }

         return view('admin.clientreport.index');
    }

    public function cortPdfReportDownload($cort_name)
    {
        $datas = CaseRegistration::where('cort_name',$cort_name)->get();

        view()->share('datas',$datas);
        $pdf = PDF::loadView('admin.pdfcortreport');
        return $pdf->download('pdfcortreport.pdf');

    }


    // public function clientPdfReportDownload($id)
    // {
    //     $datas = CaseRegistration::with([
    //         'next_case','next_case.status_name','complainant_info','second_complainant_info','third_complainant_info','secretary_info','client'
    //     ])->where('id',$id)->get();

    //     $clientName = User::where('id',$id)->get();

    //     view()->share('datas',$datas);
    //     $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_report');
    //     return $pdf->download('client_report.pdf');

    // }

    public function clientPdfReportDownload($id)
    {
        // 1. Load data
        $datas = CaseRegistration::with([
            'next_case','next_case.status_name','complainant_info',
            'second_complainant_info','third_complainant_info','secretary_info','client'
        ])->where('id', $id)->get();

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

    }

    public function pdf_admin_client_report_download(Request $request)
    {

        $case_infos = CaseRegistration::latest();

        if($request->client_id) {
            $client_id =$request->client_id;
            $case_infos->where('user_id',$client_id);

        }
        if($request->category_id){
            $category_id =$request->category_id;
            $case_infos->where('category_id',$category_id);
        }

        if($request->status_id){
            $case_infos->where('status',$request->status_id);
        }

        $case_infos = $case_infos->get();

        $client = User::where('id',$request->client_id)->first();

        // 2. Render Blade view to HTML
        $html = view('admin.pdf_viewer.pdf_admin_client_report', compact('case_infos','client'))->render();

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
        return response($mpdf->Output('client_report.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="client_report.pdf"');

    }


    public function pdf_client_case_list_download(Request $request){
        $request->flash();
        $client = \Auth::user();
        $user_id = $client->id;

        $carbon=new \Carbon\Carbon;

        $case_infos = CaseRegistration::where('user_id',$user_id)->latest()->orderBy('id','ASC');

        if($request->search_text){
            $text = $request->search_text;
            $case_infos->where(function($q) use($text){
                $q->where('case_number', $text)
                    ->orWhere('client_name','like','%'. $text .'%')
                    ->orWhere('mobile_no', $text);
            });
        }

        if($request->category_id){
            $case_infos->where('category_id', $request->category_id);
        }

        if($request->status_id){
            $case_infos->where('status', $request->status_id);
        }

        if($request->from && $request->to){
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $case_infos->whereDate('next_date','>=',$from)->whereDate('next_date','<=', $to);
        }


        $case_infos = $case_infos->with(['category','status_name','court'])->get();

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

        // view()->share('case_infos',$case_infos);
        // $pdf = PDF::loadView('admin.pdf_viewer.pdf_client_case_list');
        // $pdf->setPaper('A4', 'landscape');
        // return $pdf->download('client_case_list.pdf');
    }

    public function case_filtering_report_download_pdf(Request $request){
        $request->flash();
        $client = \Auth::user();

        $case_infos = CaseRegistration::latest();

        if($request->mobile_no) {
            $case_infos->where('mobile_no', $request->mobile_no);
        }

        if($request->case_no){
            $case_infos->where('case_number', $request->case_no);
        }


        $case_infos = $case_infos->with(['category','status_name','court','client'])->get();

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
            'orientation' => 'L', // <-- Change this from 'P' (Portrait) to 'L' (Landscape)
            'fontDir' => array_merge($fontDirs, [resource_path('fonts')]),
            'fontdata' => $fontData,
            'default_font' => 'FreeSerif',
        ]);

        // 5. Generate and return PDF
        $mpdf->WriteHTML($html);
        return response($mpdf->Output('case_filtering_report.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="case_filtering_report.pdf"');
    }
}
