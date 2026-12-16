<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Helpers\PageSL;
use App\Models\User;
use App\Models\StatusSetting;
use App\Models\CaseRegistration;
use App\Models\CaseCategory;
use App\Models\UserFeedback;
use App\Models\FixedForStep;
use App\Models\SupportTokenComment;
use Auth;

class SubContentController extends Controller
{
    public function get(Request $request, $name){


		$carbon=new \Carbon\Carbon;

		$data=[
			'carbon'=>$carbon,
			'name'=>$name
		];

		if($name=="client_report_load"){

            $user_ref_id = Auth()->user()->id;
            $clients = User::where('user_type',1)->where('status',1)->get();
            $categories = CaseCategory::where(
                'status',1
            )->orderBy('case_category','ASC')->get();

            $case_status = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

            $case_infos = CaseRegistration::latest();

            // if($request->client_id && $request->category_id){
            //     $client_id =$request->client_id;
            //     $category_id =$request->category_id;
            //     $case_infos->where(function($q) use($client_id,$category_id){
            //         $q->where('user_id',$client_id);
            //         $q->where('category_id',$category_id);
            //     });

            // }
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

            $case_infos = $case_infos->paginate(50);
            $page_sl=new PageSL($case_infos);

            $data =[
                'case_infos'=>$case_infos,
                'clients'=>$clients,
                'categories'=>$categories,
                'case_status'=>$case_status,
                'page_sl'=>$page_sl,
                'client_id'=>$request->client_id,
                'category_id'=>$request->category_id,
                'status_id'=>$request->status_id,
            ];

		}elseif($name=="court_report_load"){
            $user = Auth()->user();
            $user_ref_id = Auth()->user()->id;

            if($user->user_type == 2){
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

            $case_infos = $case_infos->paginate(50);

            $page_sl=new PageSL($case_infos);

            $data=[
                'case_infos'=>$case_infos,
                'court_id'=>$request->court_id,
                'category_id'=>$request->category_id,
                'status_id'=>$request->status_id,
                'page_sl'=>$page_sl
            ];

        }elseif($name=="user_feedback_list"){
            $data['feedbacks'] = UserFeedback::where('user_id', $request->user_id)->latest()->get();
        }elseif($name=="edit_user_feedback_form"){
            $data['editFeedback'] = UserFeedback::find($request->edit_id);

        }elseif($name=="all_case_filtering_report"){

            $all_case_fileter = CaseRegistration::latest();

            if($request->mobile_no) {
                $all_case_fileter->where('mobile_no',$request->mobile_no);
            }
            if($request->case_no){

                $all_case_fileter->where('case_number',$request->case_no);
            }

            $all_case_fileter = $all_case_fileter->paginate(10);
            $page_sl=new PageSL($all_case_fileter);

            $data =[
                'all_case_fileter'=>$all_case_fileter,
                'page_sl'=>$page_sl,
                'mobile_no'=>$request->mobile_no,
                'case_no'=>$request->case_no,
            ];
        }elseif($name=="edit_pending_case_next_date"){
            $user = auth()->user();
            $data['next_date_case'] = CaseRegistration::find($request->edit_id);

            $admin_fixed_for_ids = FixedForStep::where('status',1)
                ->whereNull('user_id')
                ->pluck('id')
                ->toArray();

            $adv_fixed_for_ids = FixedForStep::where('user_id',$user->id)
                ->where('status',1)
                ->pluck('id')
                ->toArray();

            $all_fixed_for_ids = array_merge($admin_fixed_for_ids,$adv_fixed_for_ids);

            $data['fixed_for_steps'] = FixedForStep::where('status',1)
                ->whereIn('id',$all_fixed_for_ids)
                ->orderBy('fixed_for','ASC')
                ->get();
        }elseif($name=="token_comment_list"){

            $data['token_comments'] = SupportTokenComment::where('token_id', $request->token_id)->orderBy('id','DESC')->get();

        }
        else $name='default';
		//$data['page_sl']=new PageSL($data['chapter_details']);
		return view("admin.sub_contents.{$name}", $data);

	}
}
