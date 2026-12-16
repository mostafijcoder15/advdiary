<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreNexCaseScheduleRequest;
use App\Models\CaseRegistration;
use App\Models\CaseNextSchedule;
use App\Models\StatusSetting;
use App\Models\FixedForStep;
use App\Http\Traits\fileUploadTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Illuminate\Support\Facades\Auth;

class NextCaseScheduleController extends Controller
{
    use fileUploadTrait;
    public function nextCaseStore(StoreNexCaseScheduleRequest $request)
    {
        $carbon = new \Carbon\Carbon;
        $next_date_data =CaseRegistration::find($request->caseid);
        $next_date_data->status = $request->status_id;
        $next_date_data->next_date = $carbon->parse($request->next_date)->format('Y-m-d H:i:s');
        $next_date_data->update();
        // CaseRegistration::where('id',$request->caseid)->update(['status'=>$request->status_id,'next_date'=>date('Y-m-d', strtotime($request->next_date))]);
        $Data                       = new CaseNextSchedule();
        $casedocument = null;
        $file_name = null;
        $file_extention = null;
        if ($request->case_document) {


            if ($request->hasFile('case_document')) {
                $this->folderName           = 'casedocument';
                $attachmentPaths            = $this->saveFiles($request->case_document);
                $fileInfo                   = $request->case_document->getClientOriginalName();
                $file_name                  = preg_replace('/\s+/', '-', time() . '-' . $request->case_document->getClientOriginalName());;
                $file_extention             = explode('.', $fileInfo)[1];

                if($file_extention != "png" || $file_extention != "jpg" || $file_extention != "jpeg"){
                    $fileName = preg_replace('/\s+/', '-', time() . '-' . $request->case_document->getClientOriginalName());
                    $request->case_document->move(public_path('uploads/casedocument'), $fileName);

                }
                $imges = $attachmentPaths[0] ?? null;
                $casedocument = substr(strstr($imges,"/"), 1);

            }
        }
        $Data->case_registration_id = $request->caseid;
        $Data->next_date            = $carbon->parse($request->next_date)->format('Y-m-d H:i:s');
        $Data->status               = $request->status_id;
        $Data->case_rejon           = $request->case_rejon;
        $Data->payment              = $request->payment;
        $Data->remark               = $request->remark;
        $Data->case_document        = $casedocument?$casedocument:'';
        $Data->file_name            = $file_name?$file_name:'';
        $Data->file_extention       = $file_extention?$file_extention:'';
        $Data->save();

        $notification = ['message' => 'Next date has been added successfully', 'alert-type' => 'success'];
        return Redirect()->route('case.index')->with($notification);
    }

    // public function nextCaseUpdate(StoreNexCaseScheduleRequest $request)
    // {

    //     $carbon = new \Carbon\Carbon;
    //     $next_date_data =CaseRegistration::find($request->caseregid);
    //     $next_date_data->next_date = $carbon->parse($request->next_date)->format('Y-m-d H:i:s');
    //     $next_date_data->update();

    //     // CaseRegistration::where('id',$request->caseregid)->update(['next_date'=>date('Y-m-d', strtotime($request->next_date))]);

    //     $schedule_update = CaseNextSchedule::find($request->id);
    //     $schedule_update->next_date = $carbon->parse($request->next_date)->format('Y-m-d H:i:s');
    //     $schedule_update->case_rejon = $request->case_rejon;
    //     $schedule_update->payment = $request->payment;
    //     $schedule_update->remark = $request->remark;
    //     $schedule_update->status = $request->status_id;
    //     $schedule_update->update();

    //     $notification = ['message' => 'Next date has been update successfully', 'alert-type' => 'success'];
    //     return Redirect()->route('case.details',$request->caseregid)->with($notification);
    // }

    // public function nextdateEdit($id)
    // {
    //     $nextdatecase = CaseNextSchedule::find($id);
    //     $status_setting =StatusSetting::where(
    //         'status',1
    //     )->orderBy('name','ASC')->get();
    //     return view('admin.case.nextdate_edit',compact('nextdatecase','status_setting'));
    // }

    public function details($id)
    {
        $datas = CaseRegistration::with('next_case','next_case.caseDocument','next_case.fixed_step','complainant_info','second_complainant_info','third_complainant_info','secretary_info')->where('id',$id)->get();

        // dd($datas);

        return view('admin.case.detail',compact('datas'));
    }

    public function courtReportCaseDetails($id)
    {
        $datas = CaseRegistration::with('next_case','next_case.caseDocument','next_case.fixed_step','complainant_info','second_complainant_info','third_complainant_info','secretary_info')->where('id',$id)->get();

        // dd($datas);

        return view('admin.report.cortreport.case_details',compact('datas'));
    }

    public function caseDownload($id)
    {
        $nextdatecase = CaseNextSchedule::find($id);
        $filePath = $nextdatecase->case_document;
    	$headers = ['Content-Type: application/'.$nextdatecase->file_extention];
    	$fileName = $nextdatecase->file_name.'.'.$nextdatecase->file_extention;

    	return response()->download($filePath, $fileName, $headers);
    }

    public function download_media($id, $suffix=NULL){

         return download_media($id, $suffix);
    }

    public function fixedForStep(){

        $user = Auth()->user();

        if($user->user_type == 2){

            $fixed_for_steps = FixedForStep::where('status',1)
                ->orderBy('fixed_for','ASC')
                ->paginate(50);

        }elseif($user->user_type == 1){

            $fixed_for_steps = FixedForStep::where('user_id',$user->id)
                ->where('status',1)
                ->orderBy('fixed_for','ASC')
                ->paginate(50);
        }

        $page_sl=new \App\Helpers\PageSL($fixed_for_steps);

        $data =[
            'fixed_for_steps' => $fixed_for_steps,
            'page_sl' => $page_sl
        ];

        return view('admin.fixedforstep.list', $data);
    }


    public function downloadUpcomingCases(Request $request){

            $user_id = Auth()->user()->id;
            $carbon = new \Carbon\Carbon;
            $today = $carbon->today();
            $client = Auth::user();

            $startDate = $today->copy()->addDay();      // tomorrow
            $endDate   = $today->copy()->addDays(7);    // 7th day from today

            $upcomming_case_list = CaseRegistration::where('user_id', $user_id)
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
}
