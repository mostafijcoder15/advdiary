<?php

namespace App\Http\Controllers;

use App\Models\CaseRegistration;
use App\Http\Requests\StoreCaseRegistrationRequest;
use App\Http\Requests\UpdateCaseRegistrationRequest;
use App\Interface\CaseRegistrationInterface;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CaseCategory;
use App\Models\StatusSetting;
use App\Models\Package;
use App\Models\UserWisePackage;
use App\Models\CourtDetail;
use App\Models\CaseNextSchedule;
use Auth;
use PDF;
use Mpdf\Mpdf;
use Maatwebsite\Excel\Facades\Excel;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use App\Exports\CaseExport;


class CaseRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $request->flash();
        $user_id = Auth()->user()->id;

        $carbon=new \Carbon\Carbon;

        $admin_categories_id =CaseCategory::where(
            'status',1
        )->whereNull('user_id')->pluck('id')->toArray();

        $custom_categories_id =CaseCategory::where(
                'status',1
            )->where(
                'user_id',$user_id
            )->pluck('id')->toArray();

        $all_categories_id = array_merge($admin_categories_id,$custom_categories_id);

        $categories = CaseCategory::where(
            'status',1
        )->whereIn(
            'id',$all_categories_id
        )->orderBy(
            'case_category','ASC'
        )->get();

        //$categories = CaseCategory::where('status',1)->orderBy('case_category','ASC')->get();
        $statuses = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

        $caseCount = CaseRegistration::where('user_id', $user_id)->whereNotIn('status', [5, 6, 7])->count();

        // Retrieve packages sorted by increasing case limits
        $packages = Package::orderBy('case_limit', 'asc')->get();

        $case_infos = CaseRegistration::where('user_id',$user_id)
            ->whereNotIn('status', [5, 6, 7])
            ->latest();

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


        $case_infos = $case_infos->paginate(20);

        $page_sl=new \App\Helpers\PageSL($case_infos);

        $userPackage = UserWisePackage::where('user_id',$user_id)
            ->where('package_status','active')
            ->first();

        $client = Auth::user();

        if ($userPackage) {

            if($userPackage->package_id == 1 ){
                if(empty($client->current_payment_id)){
                    $packageName = 'Free Trial';
                }else{
                    $packageName = 'Standard';
                }
            }else{
               $packageName = 'Premium (' .optional($userPackage->user_package_name)->name . ')';
            }
            // $packageName = $userPackage->package_id == 1

            //     ? 'Basic (Without SMS)' : 'Premium (' .optional($userPackage->user_package_name)->name . ')';

            // $packageLimit = $userPackage->package_id == 1
            //     ? 3 : optional($userPackage->user_package_name)->case_limit;

            if ($userPackage->package_id == 1 && empty($client->current_payment_id)) {
                $packageLimit = 3;
            }elseif($userPackage->package_id == 1 && !empty($client->current_payment_id)){
                $packageLimit = 'Unlimited';
            }elseif($userPackage->package_id != 1) {
                $caseLimit = optional($userPackage->user_package_name)->case_limit;
                if ($caseLimit >= 100000) {
                    $packageLimit = 'Unlimited';
                } else {
                    $packageLimit = $caseLimit;
                }
            }

        }else{
            $packageName ='Free Trial';
            $packageLimit = 3;
        }

        $today = $carbon->today();

        $startDate = $today->copy()->addDay();      // tomorrow
        $endDate   = $today->copy()->addDays(7);    // 7th day from today

        $total_upcoming_case = CaseRegistration::where('user_id', $user_id)
            ->whereBetween('next_date', [$startDate, $endDate])
            ->count();

        $total_pending_next_date = CaseRegistration::where('user_id', $user_id)
            ->whereNotIn('status', [5,6,7])
            ->where('next_date', '<', $today)
            ->count();

        $today_case = CaseRegistration::where('user_id', $user_id)
            ->whereDate('next_date', $today)
            ->count();

        $data=[
            'case_infos' =>$case_infos,
            'categories' =>$categories,
            'statuses' =>$statuses,
            'page_sl' =>$page_sl,
            'packageName' =>$packageName,
            'packageLimit' =>$packageLimit,
            'caseCount' =>$caseCount,
            'total_upcoming_case' => $total_upcoming_case,
            'total_pending_next_date' => $total_pending_next_date,
            'today_case' => $today_case,
            'user_id' => $user_id,
        ];

        return view('admin.case.index',$data);
    }

    public function archivedCaseList(Request $request){
        $request->flash();
        $user_id = Auth()->user()->id;

        $carbon=new \Carbon\Carbon;

        $admin_categories_id =CaseCategory::where(
            'status',1
        )->whereNull('user_id')->pluck('id')->toArray();

        $custom_categories_id =CaseCategory::where(
                'status',1
            )->where(
                'user_id',$user_id
            )->pluck('id')->toArray();

        $all_categories_id = array_merge($admin_categories_id,$custom_categories_id);

        $categories = CaseCategory::where(
            'status',1
        )->whereIn(
            'id',$all_categories_id
        )->orderBy(
            'case_category','ASC'
        )->get();


        $statuses = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

        $caseCount = CaseRegistration::where('user_id', $user_id)->whereIn('status', [5, 6, 7])->count();

        $case_infos = CaseRegistration::where('user_id',$user_id)
            ->whereIn('status', [5, 6, 7])
            ->latest();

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


        $case_infos = $case_infos->paginate(20);

        $page_sl=new \App\Helpers\PageSL($case_infos);


        $data=[
            'case_infos' =>$case_infos,
            'categories' =>$categories,
            'statuses' =>$statuses,
            'page_sl' =>$page_sl,
            'caseCount' =>$caseCount,
            'user_id' => $user_id,
        ];

        return view('admin.case.archived',$data);
    }



    // public function case_status_wise_list(Request $request, $pages)
    // {

    //     $request->flash();
    //     $user_id = Auth()->user()->id;

    //     $carbon=new \Carbon\Carbon;

    //     $categories = CaseCategory::where(
    //         'status',1
    //     )->orderBy(
    //         'case_category','ASC'
    //     )->get();

    //     $statuses = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

    //     $case_infos = CaseRegistration::where('user_id',$user_id)->latest()->orderBy('id','ASC');

    //     if($request->search_text){
    //         $text = $request->search_text;
    //         $case_infos->where(function($q) use($text){
    //             $q->where('case_number','like','%'. $text .'%');
    //             $q->orWhere('client_name','like','%'. $text .'%');
    //             $q->orWhere('mobile_no','like','%'. $text .'%');
    //             $q->orWhere('cort_name','like','%'. $text .'%');
    //         });
    //     }

    //     if($request->category_id){
    //         $case_infos->where('category_id', $request->category_id);
    //     }

    //     if($request->status_id){
    //         $case_infos->where('status', $request->status_id);
    //     }

    //     // if($request->next_date){
    //     //     $date_array = explode('to',$request->next_date);
    //     //     $from = date('d-m-Y', strtotime($date_array[0]));
    //     //     $to = date('d-m-Y', strtotime($date_array[1]));
    //     //     $case_infos->where('next_date','>=',$from)->where('next_date','<=', $to);
    //     // }

    //     if($request->from && $request->to){
    //         $from =date('Y-m-d', strtotime($request->from));
    //         $to =date('Y-m-d', strtotime($request->to));
    //         $case_infos->whereDate('next_date','>=',$from)->whereDate('next_date','<=', $to);
    //     }

    //     if($pages=="judgment"){
    //         $case_infos = $case_infos->where('status',7)->paginate(20);
    //     }elseif($pages=="pending"){
    //         $case_infos = $case_infos->where('status',1)->paginate(20);
    //     }elseif($pages=="stay"){
    //         $case_infos = $case_infos->where('status',2)->paginate(20);
    //     }elseif($pages=="injunction"){
    //         $case_infos = $case_infos->where('status',3)->paginate(20);
    //     }elseif($pages=="compromise"){
    //         $case_infos = $case_infos->where('status',6)->paginate(20);
    //     }elseif($pages=="status-quo"){
    //         $case_infos = $case_infos->where('status',4)->paginate(20);
    //     }elseif($pages=="dismissed"){
    //         $case_infos = $case_infos->where('status',5)->paginate(20);
    //     }else{
    //         $case_infos = $case_infos->paginate(20);
    //     }


    //     $page_sl=new \App\Helpers\PageSL($case_infos);

    //     $data=[
    //         'case_infos' =>$case_infos,
    //         'categories' =>$categories,
    //         'statuses' =>$statuses,
    //         'page_sl' =>$page_sl,
    //     ];

    //     return view('admin.case.case_status_wise_list',$data);
    // }


    public function case_status_wise_list(Request $request, $pages)
    {
        $request->flash();
        $user_id = Auth()->user()->id;

        $categories = CaseCategory::where('status', 1)
            ->orderBy('case_category', 'ASC')
            ->get();

        $statuses = StatusSetting::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get();

        $case_infos = CaseRegistration::where('user_id', $user_id)
            ->latest()
            ->orderBy('id', 'ASC');

        $this->applyFilters($request, $case_infos);

        $case_infos = $this->applyPageStatus($pages, $case_infos);

        $case_infos = $case_infos->paginate(20);

        $page_sl = new \App\Helpers\PageSL($case_infos);

        $data = [
            'case_infos' => $case_infos,
            'categories' => $categories,
            'statuses' => $statuses,
            'page_sl' => $page_sl,
        ];

        return view('admin.case.case_status_wise_list', $data);
    }

    private function applyFilters(Request $request, $query)
    {
        if ($request->search_text) {
            $text = $request->search_text;
            $query->where(function ($q) use ($text) {
                $q->where('case_number',  $text)
                    ->orWhere('client_name', 'like', '%' . $text . '%')
                    ->orWhere('mobile_no',  $text);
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
            $query->whereDate('next_date', '>=', $from)
                ->whereDate('next_date', '<=', $to);
        }
    }

    private function applyPageStatus($page, $query)
    {
        $statusMapping = [
            'judgment' => 7,
            'pending' => 1,
            'stay' => 2,
            'injunction' => 3,
            'compromise' => 6,
            'status-quo' => 4,
            'dismissed' => 5,
        ];

        if (array_key_exists($page, $statusMapping)) {
            return $query->where('status', $statusMapping[$page]);
        }

        return $query;
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function createCase()
    {
        $advocate_id            = Auth()->user()->id;
        $complinment_lists      = User::where('ref_id',$advocate_id)->where('status',1)->where('user_type',3)->get();
        $secretary_lists        = User::where('ref_id',$advocate_id)->where('status',1)->where('user_type',5)->get();

        $admin_categories_id =CaseCategory::where(
            'status',1
        )->whereNull('user_id')->pluck('id')->toArray();

        $custom_categories_id =CaseCategory::where(
                'status',1
            )->where(
                'user_id',$advocate_id
            )->pluck('id')->toArray();

        $all_categories_id = array_merge($admin_categories_id,$custom_categories_id);

        $categories = CaseCategory::where(
            'status',1
        )->whereIn(
            'id',$all_categories_id
        )->orderBy(
            'case_category','ASC'
        )->get();
        //$categories             = CaseCategory::where('status',1)->orderBy('case_category','ASC')->get();
        return view('admin.case.create',compact('complinment_lists','secretary_lists','categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\StoreCaseRegistrationRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreCaseRegistrationRequest $request)
    {
       $user_id = Auth()->user()->id;
       //$this->casereg->store($request);
       $case_reg = new CaseRegistration;
       $case_reg->user_id       = $user_id;
       $case_reg->case_number   = $request->case_number;
       $case_reg->category_id   = $request->category_id;
       $case_reg->case_date     = $request->case_date;
       $case_reg->client_name   = $request->client_name;
       $case_reg->other_side    = $request->other_side;
       $case_reg->mobile_no     = $request->mobile_no;
       $case_reg->payment       = $request->payment?$request->payment:0;
       $case_reg->cort_name     = $request->cort_name;
       $case_reg->save();


       $notification = ['message' => 'Case has been created successfully', 'alert-type' => 'success'];
       return Redirect()->route('case.index')->with($notification);

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CaseRegistration  $caseRegistration
     * @return \Illuminate\Http\Response
     */
    public function show(CaseRegistration $caseRegistration)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\CaseRegistration  $caseRegistration
     * @return \Illuminate\Http\Response
     */
    public function edit(CaseRegistration $caseRegistration,$id)
    {
        $advocate_id            = Auth()->user()->id;

        $complinment_lists      = User::where('ref_id',$advocate_id)->where('status',1)->where('user_type',3)->get();
        $secretary_lists        = User::where('ref_id',$advocate_id)->where('status',1)->where('user_type',5)->get();
        $caseinfo               = CaseRegistration::findOrFail($id);
        //$categories             = CaseCategory::where('status',1)->orderBy('case_category','ASC')->get();

        $admin_categories_id =CaseCategory::where(
            'status',1
        )->whereNull('user_id')->pluck('id')->toArray();

        $custom_categories_id =CaseCategory::where(
                'status',1
            )->where(
                'user_id',$advocate_id
            )->pluck('id')->toArray();

        $all_categories_id = array_merge($admin_categories_id,$custom_categories_id);

        $categories = CaseCategory::where(
            'status',1
        )->whereIn(
            'id',$all_categories_id
        )->orderBy(
            'case_category','ASC'
        )->get();

        return view('admin.case.edit',compact('caseinfo','complinment_lists','secretary_lists','categories'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\UpdateCaseRegistrationRequest  $request
     * @param  \App\Models\CaseRegistration  $caseRegistration
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCaseRegistrationRequest $request)
    {
        // $caseRegistration->fill($request->post())->save();
        //$this->casereg->update($request);

       $case_reg =  CaseRegistration::find($request->id);
       $case_reg->case_number   = $request->case_number;
       $case_reg->category_id   = $request->category_id;
       $case_reg->case_date     = $request->case_date;
       $case_reg->client_name   = $request->client_name;
       $case_reg->other_side    = $request->other_side;
       $case_reg->mobile_no     = $request->mobile_no;
       $case_reg->payment       = $request->payment?$request->payment:0;
       $case_reg->cort_name     = $request->cort_name;
       $case_reg->update();


        $notification = ['message' => 'Advocate Has Been updated successfully', 'alert-type' => 'info'];
        return Redirect()->route('case.index')->with($notification);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\CaseRegistration  $caseRegistration
     * @return \Illuminate\Http\Response
     */
    public function destroy(CaseRegistration $caseRegistration)
    {
        return back()->with('success','dd');
    }
    public function caseDelete($id)
    {
        $user = auth()->user();

        $caseDelete = CaseRegistration::find($id);

        if($caseDelete){
            crud_log($user->id, 'Delete case', 'web', $caseDelete->id);
            CaseNextSchedule::where('case_registration_id',$caseDelete->id)->delete();
            $caseDelete->delete();
        }

        return redirect()->route('case.index');
    }

    public function nextDate($id)
    {
        $case = CaseRegistration::where('id',$id)->first();
        $status_setting = StatusSetting::where(
            'status',1
        )->orderBy('name','ASC')->get();

        return view('admin.case.next_date',compact('id','case','status_setting'));
    }


    public function cortReport(Request $request)
    {
        $request->flash();

        $user            = Auth()->user();
        $advocate_id     = $user->id;
        $statuses = StatusSetting::where('status',1)->orderBy('name','ASC')->get();
        if($user->user_type == 2){
            $corts = CourtDetail::where('status',1)->orderBy('court_name','ASC')->get();
            $categories = CaseCategory::where(
                            'status',1
                        )->orderBy('case_category','ASC')->get();

        }else{
            $corts = CourtDetail::where('user_id',$advocate_id)
                ->where('status',1)
                ->orderBy('court_name','ASC')
                ->get();


            $admin_categories_id =CaseCategory::where(
                'status',1
            )->whereNull('user_id')->pluck('id')->toArray();

            $custom_categories_id =CaseCategory::where(
                    'status',1
                )->where(
                    'user_id',$advocate_id
                )->pluck('id')->toArray();

            $all_categories_id = array_merge($admin_categories_id,$custom_categories_id);

            $categories = CaseCategory::where(
                'status',1
            )->whereIn(
                'id',$all_categories_id
            )->orderBy(
                'case_category','ASC'
            )->get();

        }

        return view('admin.report.cortreport.index',compact('corts','categories','statuses'));

    }


    public function pdf_court_report_download(Request $request){

            $user_ref_id = Auth()->user()->id;
            $client = Auth::user();

            if(Auth::user()->user_type == 2){
               $case_infos = CaseRegistration::latest();
            }else{

                $case_infos = CaseRegistration::where('user_id',$user_ref_id)->latest();
            }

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




    public function getThana($id)
	{
		$thanas = \DB::table('thanas')->where('district_id', $id)->orderBy('name','ASC')->get();

		return response([
			'thanas' => $thanas
		]);
	}


    public function courtDetails(){

        $user_ref_id = Auth()->user()->id;

        $courts = CourtDetail::where('user_id', $user_ref_id)
            ->where('status',1)
            ->orderBy('court_name','ASC')
            ->get();
        return view('admin.court_details.list',compact('courts'));
    }


    public function downloadPendingCases(Request $request){

            $user_id = Auth()->user()->id;
            $carbon = new \Carbon\Carbon;
            $today = $carbon->today();
            $client = Auth::user();

            $total_pending_next_date = CaseRegistration::where('user_id', $user_id)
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


    public function todayCases(Request $request){

        $user_id = Auth()->user()->id;
        $carbon = new \Carbon\Carbon;
        $today = $carbon->today();
        $client = Auth::user();

        $today_cases = CaseRegistration::where('user_id', $user_id)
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


    public function exportCases(Request $request){
        $userId = Auth::id();

        $query = CaseRegistration::where('user_id', $userId)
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
            $from = Carbon::parse($request->from)->format('Y-m-d');
            $to   = Carbon::parse($request->to)->format('Y-m-d');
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


    public function archivedCaseListExcelDownload(Request $request){

        $userId = Auth::id();

        $query = CaseRegistration::where('user_id', $userId)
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
            $from = Carbon::parse($request->from)->format('Y-m-d');
            $to   = Carbon::parse($request->to)->format('Y-m-d');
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


    public function archivedCaseListPdfDownload(Request $request){

        $request->flash();
        $client = \Auth::user();
        $user_id = $client->id;

        $carbon = new \Carbon\Carbon;

        $case_infos = CaseRegistration::where('user_id',$user_id)
            ->whereIn('status', [5, 6, 7])
            ->latest()
            ->orderBy('id','ASC');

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
        return response($mpdf->Output('archived_case_list.pdf', 'S'), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'attachment; filename="archived_case_list.pdf"');


    }


}
