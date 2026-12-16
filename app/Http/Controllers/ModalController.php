<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ClientCategory;
use App\Models\CaseCategory;
use App\Models\StatusSetting;
use App\Models\CaseRegistration;
use App\Models\CaseNextSchedule;
use App\Models\User;
use App\Models\Package;
use App\Models\FaqSupport;
use App\Models\UserWisePackage;
use App\Models\CourtDetail;
use App\Models\FixedForStep;
use App\Models\NoticeBoard;
use App\Models\UserFeedback;
use App\Models\VideoTutorial;
use App\Models\Thana;
use App\Models\District;
use App\Models\TermsCondition;
use App\Models\ReturnPolicy;
use App\Models\SupportToken;
use App\Models\SupportTokenComment;
use App\Models\Feature;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Book;
use App\Models\Chapter;
use App\Models\SubChapter;
use App\Models\EmailValidationOtp;
use App\Models\Unpackage;
use App\Models\SupportTokenReply;
use App\Http\Traits\fileUploadTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use App\Rules\UniqueCaseNumber;
use App\Rules\EnglishOnly;
use App\Rules\UniqueGrCaseNumber;
use Carbon\Carbon;
use DB;
use Auth;
use Hash;

class ModalController extends Controller{

    use fileUploadTrait;

    public function get(Request $req, $name){
        //$user = Auth::guard('admin')->user();
        $carbon=new \Carbon\Carbon;

        $data=[
            'name'=>$name,
            'carbon'=>$carbon
        ];

        if($name=="add_client_category"){
            $data['category'] =new ClientCategory;
        }elseif($name=="edit_client_category"){
            $data['categories'] = ClientCategory::find($req->id);
        }elseif($name=="add_case_category"){
            $data['categories'] =new CaseCategory;
            $data['users'] = User::where([
                                'user_type'=>1,
                                'status'=>1
                            ])->get();

        }elseif($name=="edit_case_category"){
            $data['categories'] = CaseCategory::find($req->id);
            $data['users'] = User::where([
                            'user_type'=>1,
                            'status'=>1
                        ])->get();

        }elseif($name=="add_status_setting"){
            $data['status_setting'] =new StatusSetting;
        }elseif($name=="edit_status_setting"){
            $data['status_setting'] = StatusSetting::find($req->id);
        }elseif($name=="add_user_wise_case_category"){
            $data['categories'] =new CaseCategory;


        }elseif($name=="edit_user_wise_case_category"){
            $data['categories'] = CaseCategory::find($req->id);

        }elseif($name=="add_next_date"){
            $user = auth()->user();
            $data['case'] = CaseRegistration::find($req->id);
            $data['status_setting'] = StatusSetting::where(
                'status',1
            )->orderBy('name','ASC')->get();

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
        }elseif($name=="edit_next_date"){
            $user = auth()->user();
            $data['next_date_case'] = CaseNextSchedule::find($req->id);

            $data['status_setting'] = StatusSetting::where(
                'status',1
            )->orderBy('name','ASC')->get();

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
        }elseif($name=="add_case"){
            $advocate_id = Auth()->user()->id;

            $admin_categories_id =CaseCategory::where(
                'status',1
            )->whereNull('user_id')->pluck('id')->toArray();

            $custom_categories_id =CaseCategory::where(
                    'status',1
                )->where(
                    'user_id',$advocate_id
                )->pluck('id')->toArray();

            $all_categories_id = array_merge($admin_categories_id,$custom_categories_id);

            $data['categories'] = CaseCategory::where(
                'status',1
            )->whereIn(
                'id',$all_categories_id
            )->orderBy(
                'case_category','ASC'
            )->get();

            $data['districts'] = \DB::table('districts')->orderBy('name','asc')->get();
            $data['courts'] = CourtDetail::where('user_id', $advocate_id)->where('status',1)->orderBy('court_name','ASC')->get();


        }elseif($name=="edit_case"){
            $advocate_id = Auth()->user()->id;
            $data['caseinfo'] = CaseRegistration::find($req->id);
            $admin_categories_id =CaseCategory::where(
                'status',1
            )->whereNull('user_id')->pluck('id')->toArray();

            $custom_categories_id =CaseCategory::where(
                    'status',1
                )->where(
                    'user_id',$advocate_id
                )->pluck('id')->toArray();

            $all_categories_id = array_merge($admin_categories_id,$custom_categories_id);

            $data['categories'] = CaseCategory::where(
                'status',1
            )->whereIn(
                'id',$all_categories_id
            )->orderBy(
                'case_category','ASC'
            )->get();

            $data['districts'] = \DB::table('districts')->orderBy('name','asc')->get();
            $data['courts'] = CourtDetail::where('user_id', $advocate_id)->where('status',1)->orderBy('court_name','ASC')->get();

        }elseif($name=="add_package"){
            $data['package'] =new Package;
        }elseif($name=="edit_package"){
            $data['package'] = Package::find($req->id);
        }elseif($name=="add_edit_faq_support"){
            if($req->id){
                $data['faqSupport'] = FaqSupport::find($req->id);
            }else{
                $data['faqSupport'] = new FaqSupport;
            }
        }elseif($name=="upgrade_package"){
            $data['packages'] = Package::where('status',1)->orderBy('case_limit','asc')->get();
            $basic_package = Package::where('status',1)->first();
            $userId = Auth::user()->id;

            $userPackage = UserWisePackage::where('user_id',$userId)->where('package_status','active')->first();


            if($userPackage){
                $packageSelect = $userPackage->package_id == 1
                    ? $basic_package->price : optional($userPackage->user_package_name)->price;

                $packageId = $userPackage->package_id;

            }else{
                $packageSelect = $basic_package->price;
                $packageId = 1;
            }

            $data['packageSelect'] = $packageSelect;
            $data['packageId'] = $packageId;

            $data['userId'] =$userId;


        }elseif($name=="add_court"){
            $data['court'] =new CourtDetail;
        }elseif($name=="edit_court"){
            $data['court'] = CourtDetail::find($req->id);
        }elseif($name=="add_fixed_for"){
            $data['fixed_for_step'] =new FixedForStep;
        }elseif($name=="edit_fixed_for"){
            $data['fixed_for_step'] = FixedForStep::find($req->id);
        }elseif($name=="add_notice"){
            $data['notice_board'] =new NoticeBoard;
        }elseif($name=="edit_notice"){
            $data['notice_board'] = NoticeBoard::find($req->id);
        }elseif($name=="users_feedback"){
            $data['user_feedback'] = new UserFeedback;
            $data['user'] = User::find($req->id);
        }elseif($name=="add_video_tutorials"){
            $data['video_tutorial'] =new VideoTutorial;
        }elseif($name=="add_thana"){
            $data['thana'] =new Thana;
            $data['districts'] = \DB::table('districts')->orderBy('name','asc')->get();
        }elseif($name=="add_edit_terms_condition"){
            if($req->id){
                $data['terms_condition'] = TermsCondition::find($req->id);
            }else{
                $data['terms_condition'] = new TermsCondition;
            }
        }elseif($name=="add_edit_return_policy"){
            if($req->id){
                $data['return_policy'] = ReturnPolicy::find($req->id);
            }else{
                $data['return_policy'] = new ReturnPolicy;
            }
        }elseif($name=="add_support_token"){
            $data['support_token'] =new SupportToken;
        }elseif($name=="add_edit_features"){
            if($req->id){
                $data['features'] = feature::find($req->id);
            }else{
                $data['features'] = new feature;
            }
        }elseif($name=="upcomming_case_list"){
            $today = $carbon->today();

            $startDate = $today->copy()->addDay();      // tomorrow
            $endDate   = $today->copy()->addDays(7);    // 7th day from today

            $data['upcomming_case_list'] = CaseRegistration::where('user_id', $req->user_id)
                ->whereBetween('next_date', [$startDate, $endDate])
                ->orderBy('next_date', 'asc')
                ->paginate(20);

            $data['page_sl'] = new \App\Helpers\PageSL($data['upcomming_case_list']);

        }elseif($name=="pending_next_date_case_list"){
            $today = $carbon->today();
            $data['total_pending_next_date'] = CaseRegistration::where('user_id', $req->user_id)
                ->whereNotIn('status', [5,6,7])
                ->whereDate('next_date', '<', $today)
                ->orderBy('next_date','asc')
                ->paginate(20);

            $data['page_sl'] = new \App\Helpers\PageSL($data['total_pending_next_date']);
        }elseif($name=="change_fixed_for"){
            $data['client_fixed_for'] = FixedForStep::whereNotNull('user_id')->orderBy('fixed_for','asc')->get();
            $data['admin_fixed_for'] = FixedForStep::whereNull('user_id')->orderBy('fixed_for','asc')->get();
        }elseif($name=="change_case_category"){
            $data['clients'] = User::where('status',1)->where('user_type',1)->orderBy('id','asc')->get();
            $data['client_case_category'] = CaseCategory::whereNotNull('user_id')->orderBy('case_category','asc')->get();
            $data['admin_case_category'] = CaseCategory::whereNull('user_id')->orderBy('case_category','asc')->get();
        }elseif($name=="add_admin_user"){
            $user = new User;
            $roles = Role::orderBy('name','asc')->get();

            $rolePermissions = \DB::table("role_has_permissions")->where("role_has_permissions.role_id",$roles[0]->id)
                ->pluck('role_has_permissions.permission_id')->toArray();
            $role_has_permissions = Permission::whereIn('id',$rolePermissions)->orderBy('name','ASC')->get();
            $permissions = Permission::all();
            $permission_arry = [];
            $permission_key_val = $permissions->where('parent_id', 0)->pluck('name', 'id');

            foreach($permissions as $key=>$val){

                $permission_arry[$val->parent_id][] = $val;
            }
            $data=[
                'roles'=> $roles,
                'role_has_permissions' =>$role_has_permissions,
                'permission_key_val' => $permission_key_val,
                'permission_arry' => $permission_arry,
                'rolePermissions' => $rolePermissions
            ];
        }elseif($name=="edit_admin_user"){

            $user = User::find($req->id);
            $roles = Role::orderBy('name','asc')->get();
            // $admin_assign_role_id = $roles->where('name', $user->getRoleNames()[0])->pluck('id')->toArray();

            $permissions = Permission::all();
            $permission_arry = [];
            $permission_key_val = $permissions->where('parent_id', 0)->pluck('name', 'id');

            $admin_has_permission = $user->permissions->pluck('id')->toArray();

            foreach($permissions as $key=>$val){
                $permission_arry[$val->parent_id][] = $val;
            }


            $data=[
                'roles'=> $roles,
                'user'=>$user,
                'assigned_roles'=>$user->getRoleNames(),
                'admin_has_permission'=>$admin_has_permission,
                'permission_key_val' => $permission_key_val,
                'permission_arry' => $permission_arry
            ];

        }elseif($name=="add_permission"){
            $data['permission'] = new Permission;
            $data['roles'] = Role::orderBy('name','asc')->get();
            $data['parent'] = Permission::where('parent_id',0)->where('guard_name','web')->orderBy('name','asc')->get();
        }elseif($name=="edit_permission"){
            $data['permission'] = Permission::find($req->id);
            $data['roles'] = Role::orderBy('name','asc')->get();
            $data['parent'] = Permission::where('parent_id',0)->where('guard_name','web')->orderBy('name','asc')->get();
            $data['rolePermissions'] = DB::table("role_has_permissions")->where("permission_id",$req->id)
            ->pluck('role_id')->toArray();
        }elseif($name=="today_case_list"){
            $today = $carbon->today();
            $data['today_case'] = CaseRegistration::where('user_id', $req->user_id)
                ->whereDate('next_date', $today)
                ->orderBy('next_date','asc')
                ->paginate(20);
            $data['page_sl'] = new \App\Helpers\PageSL($data['today_case']);
        }elseif($name=="role_details"){
            $data['role']= Role::find($req->id);
            $rolePermissions = DB::table("role_has_permissions")
                ->where("role_has_permissions.role_id", $req->id)
                ->pluck('role_has_permissions.permission_id')
                ->toArray();

            $data['permissions'] = Permission::whereIn('id', $rolePermissions)
                ->orderBy('name', 'ASC')
                ->get();

        }elseif($name=="change_password"){

        }elseif($name=="add_support_token_reply"){
            $data['token_reply'] = new SupportTokenReply;
        }elseif($name=="edit_support_token_reply"){
            $data['token_reply'] =  SupportTokenReply::find($req->id);
        }
        else $name='default';


        return view("admin.modal_pages.{$name}", $data);
    }

    public function post(Request $req, $name){

        //$user=Auth::guard('admin')->user();
        $carbon=new \Carbon\Carbon;

        if($name=="add_client_category"){
            $validator=\Validator::make($req->all(), [
                'client_category'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category =new ClientCategory;
            $category->client_category = $req->client_category;
            $category->status = 1;
            $category->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_client_category"){
            $validator=\Validator::make($req->all(), [
                'client_category'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category = ClientCategory::find($req->id);
            $category->client_category = $req->client_category;
            $category->update();
            return response(['msg'=>"Updated Successfully"]);
        }elseif($name=="delete_client_category"){
            $categories =ClientCategory::find($req->delete_id);
            $categories->delete();
            return response(['msg'=>"Deleted Successfully"]);
        }elseif($name=="add_case_category"){
            $validator=\Validator::make($req->all(), [
                'case_category'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category =new CaseCategory;
            $category->case_category = $req->case_category;
            if($req->user_id){
                $category->user_id = $req->user_id;
            }
            $category->status = 1;
            $category->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_case_category"){
            $validator=\Validator::make($req->all(), [
                'case_category'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category = CaseCategory::find($req->id);
            $category->case_category = $req->case_category;
            if($req->user_id){
                $category->user_id = $req->user_id;
            }
            $category->update();
            return response(['msg'=>"Updated Successfully"]);
        }elseif($name=="delete_case_category"){
            $categories =CaseCategory::find($req->delete_id);
            $categories->delete();

            $user = auth()->user();
            crud_log($user->id, 'Delete case category', 'web', NULL);

            return response(['msg'=>"Deleted Successfully"]);

        }elseif($name=="add_status_setting"){
            $validator=\Validator::make($req->all(), [
                'status_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $status_setting =new StatusSetting;
            $status_setting->name = $req->status_name;
            $status_setting->status = 1;
            $status_setting->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_status_setting"){
            $validator=\Validator::make($req->all(), [
                'status_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $status_setting = StatusSetting::find($req->id);
            $status_setting->name = $req->status_name;
            $status_setting->update();
            return response(['msg'=>"Updated Successfully"]);

        }elseif($name=="delete_status_setting"){
            $status_setting =StatusSetting::find($req->delete_id);
            $status_setting->delete();
            return response(['msg'=>"Deleted Successfully"]);
        }elseif($name=="case_status_update"){
            $update_date = CaseRegistration::find($req->id);
            $update_date->status =$req->case_status;
            $update_date->update();

            return response(['msg'=>"Case status change successfully"]);

        }elseif($name=="add_user_wise_case_category"){
            $validator=\Validator::make($req->all(), [
                'case_category'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category =new CaseCategory;
            $category->case_category = $req->case_category;
            $category->user_id = Auth::user()->id;
            $category->status = 1;
            $category->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_user_wise_case_category"){
            $validator=\Validator::make($req->all(), [
                'case_category'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $category = CaseCategory::find($req->id);
            $category->case_category = $req->case_category;
            $category->user_id = Auth::user()->id;
            $category->update();
            return response(['msg'=>"Updated Successfully"]);
        }elseif($name=="add_next_date"){
            $validator=\Validator::make($req->all(), [
                'next_date'=>'required',
                'fixed_for_id'=>'required',
                'status_id'=>'required',
                'case_document'=>'nullable|mimes:png,jpg,jpeg,csv,xlx,xls,xlsx,docx,pdf|max:20480',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $reqNextDate  = $carbon->parse($req->next_date)->format('Y-m-d H:i:s');

            $nextDateExists = CaseNextSchedule::where('case_registration_id', $req->case_id)->whereDate('next_date', $reqNextDate)->exists();

            if($nextDateExists){
                return response(['msg'=>"This next date already exists for this case"], 422);
            }


            $case_next_date =CaseRegistration::find($req->case_id);
            $case_next_date->status = $req->status_id;
            $case_next_date->next_date = $carbon->parse($req->next_date)->format('Y-m-d H:i:s');
            $case_next_date->update();

            $next_schedule = new CaseNextSchedule;
            $next_schedule->case_registration_id = $req->case_id;
            $next_schedule->next_date            = $carbon->parse($req->next_date)->format('Y-m-d');
            $next_schedule->status               = $req->status_id;
            $next_schedule->fixed_for_id         = $req->fixed_for_id;
            $next_schedule->remark               = $req->remark;
            $next_schedule->payment              = $req->payment;

            if($req->case_document instanceof \Illuminate\Http\UploadedFile){
                $media=upload_media($req->case_document);
                $next_schedule->document_id = $media->id;
            }

            $next_schedule->save();

            $user = auth()->user();

            crud_log($user->id, "Next date added for case no {$case_next_date->case_number}", 'web', $case_next_date->id);

            return response(['msg'=>"Next date has been added successfully"]);

        }elseif($name=="edit_next_date"){
            $validator=\Validator::make($req->all(), [
                'next_date'=>'required',
                'fixed_for_id'=>'required',
                'status_id'=>'required',
                //'case_document'=>'nullable|mimes:png,jpg,jpeg,csv,xlx,xls,xlsx,docx,pdf|max:20480',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $user = auth()->user();

            $case_next_date =CaseRegistration::find($req->case_id);
            $case_next_date->status = $req->status_id;
            $case_next_date->next_date = $carbon->parse($req->next_date)->format('Y-m-d H:i:s');
            $case_next_date->update();

            $schedule_update = CaseNextSchedule::find($req->id);
            $schedule_update->next_date = $carbon->parse($req->next_date)->format('Y-m-d H:i:s');
            $schedule_update->fixed_for_id = $req->fixed_for_id;
            $schedule_update->remark = $req->remark;
            $schedule_update->status = $req->status_id;
            $schedule_update->payment = $req->payment;

            if($req->case_document instanceof \Illuminate\Http\UploadedFile){
                delete_media($schedule_update->document_id);
                $media = upload_media($req->case_document);
                $schedule_update->document_id = $media->id;
            }


            // if ($req->hasFile('case_document')) {
            //     $oldFilePath = $schedule_update->case_document;
            //     $file = $req->file('case_document');
            //     $this->folderName  = 'casedocument';
            //     $fileInfo          = $req->case_document->getClientOriginalName();
            //     $file_name         = preg_replace('/\s+/', '-', time() . '-' . $req->case_document->getClientOriginalName());
            //     $attachmentPaths   = $file->storeAs('casedocument', $file_name, 'public');
            //     //$file_extention    = explode('.', $fileInfo)[1];
            //     $casedocument = $this->folderName . '/' . $file_name;

            //     if (!empty($oldFilePath) && file_exists(storage_path('app/public/' . $oldFilePath)) && !is_dir(storage_path('app/public/' . $oldFilePath))) {
            //         unlink(storage_path('app/public/' . $oldFilePath));
            //     }

            //     $schedule_update->case_document = $casedocument;

            // }

            $schedule_update->update();

            crud_log($user->id, "Next date updated for case no {$case_next_date->case_number}", 'web', $case_next_date->id);


            return response(['msg'=>"Next date has been updated successfully"]);
        }elseif($name=="add_case"){
            $validator=\Validator::make($req->all(), [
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
                'case_date' =>'required',
                // 'case_number'=>'required|min:3|max:150|regex:/^[0-9]+(\/[0-9]+)*$/',
                'case_number' => [
                    'nullable',
                    'required_unless:category_id,3', // validate only if category_id != 3
                    'min:3',
                    'max:150',
                    // 'regex:/^[0-9]+(\/[0-9]+)*$/',
                    'regex:/^\d+\/\d+$/',
                    // new EnglishOnly,
                    new UniqueCaseNumber($req->category_id, $req->district_id, $req->thana_id, $req->court_id),

                ],
                // 'cort_name' =>['required', new EnglishOnly],
                'court_id'=>'required',
                'other_side' =>['required', new EnglishOnly],
                'category_id'=>'required',
                'gr_case_no'=>[
                    'nullable',
                    'required_if:category_id,3', // validate only if category_id == 3
                    new UniqueGrCaseNumber($req->category_id, $req->district_id, $req->thana_id, $req->court_id),
                ],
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

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth()->user();

            $user_id = $user->id;

            $caseCount = CaseRegistration::where('user_id',$user_id)->count();

            // $userPackage = UserWisePackage::where('user_id', $user_id)
            //     ->where('package_status', 'active')
            //     ->latest('id')
            //     ->first();

            // $packageLimit = $userPackage ? optional($userPackage->user_package_name)->case_limit ?? 0 : 0;

            // Latest purchased package = users.current_user_pkg_id (updated on every payment).
            // Monthly renewals update this field WITHOUT a new user_wise_packages row.
            $userPackage = Package::where('id', $user->current_user_pkg_id)->first();

            // Fallback: no package found for current_user_pkg_id,
            // then use the latest active row from user_wise_packages
            if (!$userPackage) {
                $userPackage = UserWisePackage::where('user_id', $user_id)
                    ->where('package_status', 'active')
                    ->latest('id')
                    ->first();

                $packageLimit = $userPackage ? $userPackage->user_package_name->case_limit ?? 0 : 0;
            } else {
                $packageLimit = $userPackage->case_limit ?? 0;
            }

            if($caseCount >= 3 && $user->new_subscriber_status == 0){
                return response(['msg' => 'To start submitting your cases. Activate your subscription now and enjoy uninterrupted access!'], 403);
            }

            if($user->current_user_pkg_id == 1 ){ //unpackage
                if($caseCount >= 3 && empty($user->current_payment_id)){
                    return response(['msg' => 'Need more case submissions? Upgrade your package today and keep moving forward!'], 403);
                }

            }
            // Package
            if ((!$userPackage || $caseCount >= $packageLimit) && $user->current_user_pkg_id != 1) {
                return response(['msg' => 'Need more case submissions? Upgrade your package today and keep moving forward!'], 403);
            }


            if($user->monthly_payment_status == 0){
                return response(['msg' => 'Keep your case submissions active! Complete your monthly package payment now and continue without interruption.'], 403);
            }

            if($user->yearly_payment_status == 1){
                return response(['msg' => 'To continue submitting your cases. Renew your annual subscription fee today and stay ahead.'], 403);
            }

            $case_reg = new CaseRegistration;
            $case_reg->user_id       = $user_id;
            $case_reg->district_id   = $req->district_id;
            $case_reg->thana_id    = $req->thana_id;
            $case_reg->case_number   = $req->case_number;
            $case_reg->category_id   = $req->category_id;
            $case_reg->gr_case_no    = $req->gr_case_no;
            $case_reg->case_date     = $req->case_date;
            $case_reg->client_name   = $req->client_name;
            $case_reg->other_side    = $req->other_side;
            $case_reg->mobile_no     = $req->mobile_no;
            $case_reg->payment       = $req->payment?$req->payment:0;
            $case_reg->court_id      = $req->court_id;
            $case_reg->remarks      = $req->remarks;
            $case_reg->save();

            crud_log($user->id, 'Create new case', 'web', $case_reg->id);

            return response(['msg'=>"Saved successfully"]);

        }elseif($name=="edit_case"){
            $validator=\Validator::make($req->all(), [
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
                'case_date' =>'required',
                // 'case_number'=>'required|min:3|max:150|regex:/^[0-9]+(\/[0-9]+)*$/',
                'case_number' => [
                    'nullable',
                    'required_unless:category_id,3', // validate only if category_id != 3
                    'min:3',
                    'max:150',
                    // 'regex:/^[0-9]+(\/[0-9]+)*$/',
                    'regex:/^\d+\/\d+$/',
                    // new EnglishOnly,
                    new UniqueCaseNumber($req->category_id, $req->district_id, $req->thana_id, $req->court_id,$req->id),

                ],
                // 'cort_name' =>['required', new EnglishOnly],
                'court_id'=>'required',
                'other_side' =>['required', new EnglishOnly],
                'category_id'=>'required',
                'gr_case_no'=>[
                    'nullable',
                    'required_if:category_id,3', // validate only if category_id == 3
                    new UniqueGrCaseNumber($req->category_id, $req->district_id, $req->thana_id, $req->court_id,$req->id),
                ],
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

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = Auth()->user();

            $case_reg =  CaseRegistration::find($req->id);
            $case_reg->district_id   = $req->district_id;
            $case_reg->thana_id    = $req->thana_id;
            $case_reg->case_number   = $req->case_number;
            $case_reg->category_id   = $req->category_id;
            $case_reg->gr_case_no    = $req->gr_case_no;
            $case_reg->case_date     = $req->case_date;
            $case_reg->client_name   = $req->client_name;
            $case_reg->other_side    = $req->other_side;
            $case_reg->mobile_no     = $req->mobile_no;
            $case_reg->payment       = $req->payment?$req->payment:0;
            $case_reg->court_id      = $req->court_id;
            $case_reg->remarks       = $req->remarks;
            $case_reg->update();

            crud_log($user->id, 'Updated case', 'web', $case_reg->id);

            return response(['msg'=>"Updated successfully"]);
        }elseif($name=="add_package"){
            $validator=\Validator::make($req->all(), [
                'name'=>'required',
                'case_limit'=>'required',
                'price'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $packages = new Package;
            $packages->name = $req->name;
            $packages->case_limit = $req->case_limit;
            $packages->price = $req->price;
            $packages->status = 1;
            $packages->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_package"){
            $validator=\Validator::make($req->all(), [
                'name'=>'required',
                'case_limit'=>'required',
                'price'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $packages = Package::find($req->id);
            $packages->name = $req->name;
            $packages->case_limit = $req->case_limit;
            $packages->price = $req->price;
            $packages->update();

            return response(['msg'=>"Update Successfully"]);

        }elseif($name=="delete_package"){
            $data = Package::find($req->delete_id);
            if($data){
                $data->delete();
            }

            return response(['msg'=>"Deleted Successfully"]);

        }elseif($name=="add_edit_faq_support"){

            $validator=\Validator::make($req->all(), [
                'faq_file'=> 'required|mimes:pdf',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->id){

                $faqSupport = FaqSupport::find($req->id);
                $data = $req->all();

                if($req->hasFile('faq_file')) {
                    // Get the old file name
                    $oldFileName = $faqSupport->faq_file;

                    $originName = $req->file('faq_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('faq_file')->getClientOriginalExtension();
                    $newFileName = $fileName . time() . '.' . $extension;
                    $req->file('faq_file')->move(public_path('faq_support'), $newFileName);

                    $data['faq_file'] = $newFileName;

                    // Delete the old file if it exists
                    $oldFilePath = public_path('faq_support') . '/' . $oldFileName;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                $faqSupport->update($data);

            }else{

                $data = $req->all();

                if($req->hasFile('faq_file')) {
                    $originName = $req->file('faq_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('faq_file')->getClientOriginalExtension();
                    $fileName =$fileName.time().'.'.$extension;

                    $req->file('faq_file')->move(public_path('faq_support'), $fileName);
                    $data['faq_file']=$fileName;
                }

                FaqSupport::create($data);

            }
            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="add_court"){
            $validator=\Validator::make($req->all(), [
                //'court_name'=>['required', new EnglishOnly],
                'court_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $court =new CourtDetail;
            $court->fill($req->all());
            $court->user_id = auth()->user()->id;
            $court->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_court"){
            $validator=\Validator::make($req->all(), [
                // 'court_name'=>['required', new EnglishOnly],
                'court_name'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $court = CourtDetail::find($req->id);
            $court->court_name = $req->court_name;
            $court->update();
            return response(['msg'=>"Updated Successfully"]);
        }elseif($name=="delete_court"){
            $data = CourtDetail::find($req->delete_id);
            if($data){
                $data->delete();
            }
            return response(['msg'=>"Deleted Successfully"]);
        }elseif($name=="add_fixed_for"){
            $validator=\Validator::make($req->all(), [
                'fixed_for'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = auth()->user();

            $fixed =new FixedForStep;
            $fixed->fixed_for = $req->fixed_for;
            if($user->user_type==1){
                $fixed->user_id = $user->id;
            }
            $fixed->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_fixed_for"){
            $validator=\Validator::make($req->all(), [
                'fixed_for'=>['required', new EnglishOnly],
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $user = auth()->user();
            $fixed = FixedForStep::find($req->id);
            $fixed->fixed_for = $req->fixed_for;
            if($user->user_type == 1){
                $fixed->user_id = $user->id;
            }
            $fixed->update();
            return response(['msg'=>"Updated Successfully"]);
        }elseif($name=="delete_fixed_for"){
            $user = auth()->user();

            $data = FixedForStep::find($req->delete_id);

            if($data){
                $data->delete();
                crud_log($user->id, 'Delete fixed for', 'web', NULL);
            }

            return response(['msg'=>"Deleted Successfully"]);

        }elseif($name=="add_notice"){
            $validator=\Validator::make($req->all(), [
                'notice'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = auth()->user();

            $notice_board =new NoticeBoard;
            $notice_board->notice = $req->notice;
            $notice_board->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_notice"){
            $validator=\Validator::make($req->all(), [
                'notice'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }
            $user = auth()->user();
            $notice_borad = NoticeBoard::find($req->id);
            $notice_borad->notice = $req->notice;

            $notice_borad->update();
            return response(['msg'=>"Updated Successfully"]);

        }elseif($name=="delete_notice"){
            $data = NoticeBoard::find($req->delete_id);
            if($data){
                $data->delete();
            }
            return response(['msg'=>"Deleted Successfully"]);
        }elseif($name=="notice_pulished"){

            if($req->published_status == 'true'){
                $data = NoticeBoard::find($req->id);
                $data->status = 1;
                $data->update();
            }elseif($req->published_status == 'false'){
                $data = NoticeBoard::find($req->id);
                $data->status = 0;
                $data->update();
            }
            return response(['msg'=>"The notice status has been updated successfully."]);

        }elseif($name=="add_user_feedback"){
            $validator=\Validator::make($req->all(), [
                'feedback'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = auth()->user();

            $user_feedback =new UserFeedback;
            $user_feedback->feedback = $req->feedback;
            $user_feedback->user_id = $req->user_id;
            $user_feedback->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="update_user_feedback"){
            $validator=\Validator::make($req->all(), [
                'feedback'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user_feedback = UserFeedback::find($req->edit_id);
            $user_feedback->feedback = $req->feedback;
            $user_feedback->update();
            return response(['msg'=>"Updated Successfully"]);

        }elseif($name=="delete_user_feedback"){
            $data = UserFeedback::find($req->delete_id);
            if($data){
                $data->delete();
            }
            return response(['msg'=>"Deleted Successfully"]);

        }elseif($name=="add_video_tutorials"){

            $rules = [
                'video_type' => 'required|in:uploaded,youtube_link',
            ];

            if ($req->video_type === 'uploaded') {
                $rules['uploaded_video'] = 'required|file|mimetypes:video/mp4,video/avi,video/mpeg|max:51200'; // max 50MB
                $rules['thumbnail'] = 'required|image|mimes:jpg,jpeg,png|max:2048'; // max 2MB
            } elseif ($req->video_type === 'youtube_link') {
                $rules['youtube_link'] = 'required|url';
            }

            $messages = [
                'video_type.required' => 'Please select a video type.',
                'video_type.in' => 'The selected video type is invalid.',

                'uploaded_video.required' => 'Please upload a video file.',
                'uploaded_video.mimetypes' => 'Only MP4, AVI, or MPEG formats are allowed.',
                'uploaded_video.max' => 'The video file must not exceed 50MB.',

                'thumbnail.required' => 'Please upload a thumbnail image.',
                'thumbnail.image' => 'The thumbnail must be a valid image.',
                'thumbnail.mimes' => 'The thumbnail must be a file of type: jpg, jpeg, png.',
                'thumbnail.max' => 'The thumbnail must not exceed 2MB.',

                'youtube_link.required' => 'Please provide a YouTube video link.',
                'youtube_link.url' => 'The YouTube link must be a valid URL.',
            ];

            // Validate
            $validator = \Validator::make($req->all(), $rules, $messages);

            if ($validator->fails()) {
                $errors = $validator->errors()->all();
                return response(['msg' => $errors[0]], 422);
            }

            $data = [
                'title' => $req->title,
                'description' => $req->description,
                'time_duration' => $req->time_duration,
                'video_type' => $req->video_type,
            ];

            if ($req->video_type === 'uploaded' && $req->hasFile('uploaded_video') && $req->hasFile('thumbnail')) {
                $data['uploaded_video'] = $req->file('uploaded_video')->store('videos', 'public');
                $data['thumbnail'] = $req->file('thumbnail')->store('thumbnails', 'public');
            } elseif ($req->video_type === 'youtube_link') {
                $data['youtube_link'] = $req->youtube_link;
            }

            VideoTutorial::create($data);

            return response(['msg' => 'Video added successfully.'], 200);

        }elseif($name=="delete_video_tutorial"){
            $data = VideoTutorial::find($req->delete_id);
            if($data){
                $data->delete();
            }

            return response(['msg'=>"Deleted Successfully"]);
        }elseif($name=="add_thana"){
            $validator=\Validator::make($req->all(), [
                'thana_name'=>'required',
                'district_id'=>'required',
            ],[
                'distinct_id.required'=>'Please select a district',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $thana = new Thana;
            $thana->district_id = $req->district_id;
            $thana->name = $req->thana_name;
            $thana->save();
            return response(['msg'=>"Thana added Successfully"]);

        }elseif($name=="add_edit_terms_condition"){

            $validator=\Validator::make($req->all(), [
                'upload_file'=> 'required|mimes:pdf',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->id){

                $terms_condition = TermsCondition::find($req->id);
                $data = $req->all();

                if($req->hasFile('upload_file')) {
                    // Get the old file name
                    $oldFileName = $terms_condition->upload_file;

                    $originName = $req->file('upload_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('upload_file')->getClientOriginalExtension();
                    $newFileName = $fileName . time() . '.' . $extension;
                    $req->file('upload_file')->move(public_path('terms_condition'), $newFileName);

                    $data['upload_file'] = $newFileName;

                    // Delete the old file if it exists
                    $oldFilePath = public_path('terms_condition') . '/' . $oldFileName;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                $terms_condition->update($data);

            }else{

                $data = $req->all();

                if($req->hasFile('upload_file')) {
                    $originName = $req->file('upload_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('upload_file')->getClientOriginalExtension();
                    $fileName =$fileName.time().'.'.$extension;

                    $req->file('upload_file')->move(public_path('terms_condition'), $fileName);
                    $data['upload_file']=$fileName;
                }

                TermsCondition::create($data);

            }
            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="add_edit_return_policy"){

            $validator=\Validator::make($req->all(), [
                'upload_file'=> 'required|mimes:pdf',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->id){

                $return_policy = ReturnPolicy::find($req->id);
                $data = $req->all();

                if($req->hasFile('upload_file')) {
                    // Get the old file name
                    $oldFileName = $return_policy->upload_file;

                    $originName = $req->file('upload_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('upload_file')->getClientOriginalExtension();
                    $newFileName = $fileName . time() . '.' . $extension;
                    $req->file('upload_file')->move(public_path('return_policy'), $newFileName);

                    $data['upload_file'] = $newFileName;

                    // Delete the old file if it exists
                    $oldFilePath = public_path('return_policy') . '/' . $oldFileName;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }

                $return_policy->update($data);

            }else{

                $data = $req->all();

                if($req->hasFile('upload_file')) {
                    $originName = $req->file('upload_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('upload_file')->getClientOriginalExtension();
                    $fileName =$fileName.time().'.'.$extension;

                    $req->file('upload_file')->move(public_path('return_policy'), $fileName);
                    $data['upload_file']=$fileName;
                }

                ReturnPolicy::create($data);

            }
            return response(['msg'=>"Saved Successfully"]);
        }elseif($name=="add_support_token"){
            $validator=\Validator::make($req->all(), [
                'token' => 'required'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $auth_user = Auth::user();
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
            $tokenData->token = $req->token;
            if($req->attatchment_file instanceof \Illuminate\Http\UploadedFile){
                $media = upload_media($req->attatchment_file);
                $tokenData->attatchment_id = $media->id;
            }

            $tokenData->save();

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

            return response(['msg'=>"Token create successfully."]);
        }elseif($name=="sms_status_change"){
            if($req->checked_val ==1){
                $sms_status = 1;
            }else{
                $sms_status = 0;
            }

            $smsStatus = CaseRegistration::find($req->case_id);
            $smsStatus->sms_status = $sms_status;
            $smsStatus->save();
            return response(['msg'=>"SMS Status Change Successfully."]);

        }elseif($name=="client_sms_send"){
            $sms_message = $req->message;

            // Case 1: Select All Across Pages
            if ($req->has('selectAllAcrossPages') && $req->selectAllAcrossPages) {
                $query = User::query();

                // 🔹 Apply same filters you used on the advocates list page
                if ($req->filled('client_id')) {
                    $query->where('client_id', $req->client_id);
                }
                if ($req->filled('category_id')) {
                    $query->where('category_id', $req->category_id);
                }
                if ($req->filled('district_id')) {
                    $query->where('district_id', $req->district_id);
                }
                if ($req->filled('status_id')) {
                    $query->where('status', $req->status_id);
                }
                if ($req->filled('from') && $req->filled('to')) {
                    $query->whereBetween('reg_date', [
                        Carbon::parse($req->from)->startOfDay(),
                        Carbon::parse($req->to)->endOfDay()
                    ]);
                }
                if ($req->filled('search_text')) {
                    $query->where(function ($q) use ($req) {
                        $q->where('email', 'like', '%' . $req->search_text . '%')
                        ->orWhere('phone', 'like', '%' . $req->search_text . '%');
                    });
                }

                $clients = $query->where([
                    ['category_id', 1],
                    ['user_type', 1],
                ])->get();

            } else {
                // Case 2: Only selected IDs
                $ids = $req->selectedIds ?? [];
                $clients = User::where([
                    ['category_id', 1],
                    ['user_type', 1],
                ])->whereIn('id', $ids)->get();
            }


            foreach($clients as $row){
                $send_mobile_no = $row->phone;
                if($send_mobile_no){
                    $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
                    //$message = $sms_message ;
                    $url = "http://api.greenweb.com.bd/api.php?json";
                    $data= array(
                        'to'=>"$send_mobile_no",
                        'message'=>"$sms_message",
                        'token'=>"$token"
                    );

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$url);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    curl_setopt($ch, CURLOPT_ENCODING, '');
                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $smsresult = curl_exec($ch);
                }
            }
            return response(['msg'=>"SMS send successfully."]);

        }elseif($name=="client_sms_send_old"){
            $ids = $req->selectedIds;
            $sms_message = $req->message;

            $clients = User::whereIn('id', $ids)->get();

            foreach($clients as $row){
                $send_mobile_no = $row->phone;
                if($send_mobile_no){
                    $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
                    //$message = $sms_message ;
                    $url = "http://api.greenweb.com.bd/api.php?json";
                    $data= array(
                        'to'=>"$send_mobile_no",
                        'message'=>"$message",
                        'token'=>"$token"
                    );

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL,$url);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
                    curl_setopt($ch, CURLOPT_ENCODING, '');
                    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    $smsresult = curl_exec($ch);
                }
            }

            return response(['msg'=>"SMS send successfully."]);
        }elseif($name=="add_edit_features"){

            $validator=\Validator::make($req->all(), [
                'upload_file'=> 'required|mimes:pdf',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->id){

                $features = Feature::find($req->id);
                $data = $req->all();

                if($req->hasFile('upload_file')) {
                    // Get the old file name
                    $oldFileName = $features->upload_file;

                    $originName = $req->file('upload_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('upload_file')->getClientOriginalExtension();
                    $newFileName = $fileName . time() . '.' . $extension;
                    $req->file('upload_file')->move(public_path('features'), $newFileName);

                    $data['upload_file'] = $newFileName;

                    // Delete the old file if it exists
                    $oldFilePath = public_path('features') . '/' . $oldFileName;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                $features->update($data);

            }else{

                $data = $req->all();

                if($req->hasFile('upload_file')) {
                    $originName = $req->file('upload_file')->getClientOriginalName();
                    $fileName = pathinfo($originName, PATHINFO_FILENAME);
                    $extension = $req->file('upload_file')->getClientOriginalExtension();
                    $fileName =$fileName.time().'.'.$extension;

                    $req->file('upload_file')->move(public_path('features'), $fileName);
                    $data['upload_file']=$fileName;
                }

                Feature::create($data);

            }
            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="add_pending_case_next_date"){
            $validator=\Validator::make($req->all(), [
                'next_date'=> 'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $case_next_date =CaseRegistration::find($req->case_id);
            $case_next_date->next_date = $carbon->parse($req->next_date)->format('Y-m-d H:i:s');
            $case_next_date->update();

            $next_schedule = new CaseNextSchedule;
            $next_schedule->case_registration_id = $req->case_id;
            $next_schedule->next_date            = $carbon->parse($req->next_date)->format('Y-m-d');
            $next_schedule->fixed_for_id         = $req->fixed_for_id;
            $next_schedule->payment              = $req->payment;
            $next_schedule->save();
            return response(['msg'=>"Saved Successfully"]);
        }elseif($name=="change_fixed_for"){
            $validator=\Validator::make($req->all(), [
                'client_fixed_for_id'=> 'required',
                'admin_fixed_for_id'=> 'required',
            ],[
                'client_fixed_for_id.required'=>'Please select client fixed for',
                'admin_fixed_for_id.required'=>'Please select admin fixed for',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->client_fixed_for_id && $req->admin_fixed_for_id){

                CaseNextSchedule::where('fixed_for_id', $req->client_fixed_for_id)
                    ->update(['fixed_for_id' => $req->admin_fixed_for_id]);
            }

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="change_case_category"){
            $validator=\Validator::make($req->all(), [
                //'client_id'=> 'required',
                'client_category_id'=> 'required',
                'admin_category_id'=> 'required',
            ],[
                //'client_id.required'=>'Please select a client',
                'client_category_id.required'=>'Please select client category',
                'admin_category_id.required'=>'Please select admin category',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            if($req->client_category_id && $req->admin_category_id){

                CaseRegistration::where('category_id', $req->client_category_id)
                    ->update([
                        'category_id' => $req->admin_category_id
                    ]);
            }

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="add_admin_user"){

            $validator=\Validator::make($req->all(), [
                'user_name'=> 'required',
                'email' => 'required|email|unique:users',
                'phone' => [
                    'required',
                    'unique:users,phone',
                    'regex:/^\d{11}$/'
                ],
                'role'=> 'required',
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
                'user_name.required'=>'The name field is required',
                'email.required' => 'Email field is required.',
                'email.unique' => 'This Email field is already exist.',
                'phone.required' => 'The phone field is required.',
                'phone.unique' => 'This phone number is already taken.',
                'phone.regex' => 'The phone number must be exactly 11 digits.',
                'user_role_type.required'=>'Please select a user role',
                'password.required' => 'Password field is required.',
                'regex' => 'The :attribute must contain at least one lowercase, uppercase, digit and special character.'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = new User();
            $user->name = $req->user_name;
            $user->email = $req->email;
            $user->phone = $req->phone;
            $user->user_role_type = $req->role;
            $user->user_type = 2;
            $user->status = 1;
            $user->password = Hash::make($req->password);
            $user->reg_date = Carbon::now()->toDateTimeString();
            $user->save();

            $role = Role::find($user->user_role_type);
            $user->assignRole($role);
            $user->givePermissionTo($req->permissions);

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_admin_user"){
            $validator=\Validator::make($req->all(), [
                'user_name'=> 'required',
                'email' => 'required|email',
                'phone' => [
                    'required',
                    'regex:/^\d{11}$/'
                ],
                'role'=> 'required',
            ],
            [
                'user_name.required'=>'The name field is required',
                'email.required' => 'Email field is required.',
                'phone.required' => 'The phone field is required.',
                'phone.regex' => 'The phone number must be exactly 11 digits.',
                'role.required'=>'Please select a user role',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user =  User::find($req->id);
            $user->name = $req->user_name;
            $user->email = $req->email;
            $user->phone = $req->phone;
            $user->user_role_type = $req->role;
            $user->update();

            $assigned_roles=$user->getRoleNames();

            foreach($assigned_roles as $row){
                $user->removeRole($row);
            }

            $role=Role::find($req->role);
            $user->assignRole($role);

            \DB::table("model_has_permissions")->where('model_id',$req->id)->delete();

            $user->givePermissionTo($req->permissions);

            return response(['msg'=>"Updated Successfully"]);

        }elseif($name=="create_role"){

            $validator=\Validator::make($req->all(), [
                'role_name'=> 'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $oldRoleName = Role::where('name', $req->role_name)->exists();
            if($oldRoleName){
                return response(['msg'=>"This role name is already exist."], 422);
            }

            $role = new Role;
            $role->name = $req->role_name;
            $role->guard_name = 'web';
            $role->save();

            if(!empty($req->permissions)){
                foreach($req->permissions as $permission){
                    $role->givePermissionTo($permission);
                }
            }

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="update_role"){

            $validator=\Validator::make($req->all(), [
                'role_name'=> 'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $role = Role::find($req->id);
            $role->name = $req->role_name;
            $role->update();

            $old_permission = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$req->id);
            $old_permission_ids = $old_permission->pluck('permission_id')->toArray();

            $model_has_role = DB::table("model_has_roles")->where('role_id', $req->id)->pluck('model_id')->toArray();

            if($model_has_role)
            {
                foreach($model_has_role as $val){
                    DB::table('model_has_permissions')->whereIn('permission_id', $old_permission_ids)->where('model_id', $val)->delete();

                    if (!empty($req->input('permissions'))) {
                        $admin= User::find($val);
                        $admin->givePermissionTo($req->permissions);
                    }
                }
            }

            $old_permission->delete();

            if (!empty($req->input('permissions'))) {
                foreach ($req->input('permissions') as $key => $value) {
                    $role->givePermissionTo($value);
                }
            }


            return response(['msg'=>"Update Successfully"]);

        }elseif($name=="delete_user_role"){

            $role = Role::find($req->delete_id);
            $role->delete();

            DB::table("role_has_permissions")->where("role_has_permissions.role_id",$req->delete_id)->delete();

            return response(['msg'=>"Deleted Successfully"]);

        }elseif($name=="add_permission"){

            $validator=\Validator::make($req->all(), [
                'permission_name' => 'required|unique:permissions,name'
            ],[
                'permission_name.required'=>'The permission name field is required',
                'permission_name.unique'=>'The permission name is already exist.'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $permission = new Permission;
            $permission->name = $req->permission_name;
            if ($req->has_parent !="") {
                $permission->parent_id = $req->has_parent;
            }
            $permission->guard_name = 'web';
            $permission->save();

            if(!empty($req->roles)){
                foreach($req->roles as $role){
                    $permission->assignRole($role);
                }
            }

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_permission"){
            $validator=\Validator::make($req->all(), [
                'permission_name' => 'required'
            ],[
                'permission_name.required'=>'The permission name field is required',
            ]);

            $permission = Permission::find($req->id);
            $permission->name = $req->permission_name;
            if ($req->has_parent !="") {
                $permission->parent_id = $req->has_parent;
            }
            $permission->update();

            DB::table("role_has_permissions")->where("permission_id",$req->id)->delete();
            if(!empty($req->roles)){
                foreach($req->roles as $role){
                    $permission->assignRole($role);
                }
            }

            return response(['msg'=>"Updated Successfully"]);

        }elseif($name=="delete_permissions"){

            $permission = Permission::find($req->delete_id);
            $permission->delete();

            return response(['msg'=>"Deleted Successfully"]);

        }elseif($name=="add_support_token_comment"){

            $validator=\Validator::make($req->all(), [
                'token_comment' => 'required'
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = auth()->user();

            $tokenData =  new SupportTokenComment;
            $tokenData->token_id = $req->id;
            $tokenData->token_comment = $req->token_comment;
            if($req->attatchment_file instanceof \Illuminate\Http\UploadedFile){
                $media = upload_media($req->attatchment_file);
                $tokenData->attatchment_id = $media->id;
            }

            if($user->user_type == 1){
                $tokenData->type = 'client';
            }else{
                $tokenData->type = 'admin';
            }

            $tokenData->save();

            // FCM: admin reply -> ticket owner; client comment -> advdiary_admin (admin_support topic)
            try {
                $ticket = \App\Models\SupportToken::find($tokenData->token_id);
                if ($ticket) {
                    if ($tokenData->type === 'admin') {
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

            return response(['msg'=>"Token comment saved successfully"]);

        }elseif($name=="token_read_at_update"){
            $user = auth()->user();

            $field = $user->user_type == 1 ? 'admin_read_at' : 'client_read_at';
            $type  = $user->user_type == 1 ? 'admin' : 'client';

            SupportTokenComment::where('token_id', $req->id)
                ->where('type', $type)
                ->whereNull($field)
                ->update([$field => Carbon::now()->toDateTimeString()]);

            return response(['msg' => "Token read at updated successfully"]);

        }elseif($name=="notice_reorder"){

            foreach ($req->order as $item) {
                NoticeBoard::where('id', $item['id'])
                    ->update(['position' => $item['position']]); // assuming you have `position` column
            }

            return response()->json(['status' => true, 'msg' => 'Successfully updated']);
        }elseif($name=="store_book"){
            $validator = \Validator::make($req->all(), [
                'heading' => 'required|string|max:255',
                'chapter' => 'required|array',
                'chapter.*.title' => 'required|string|max:255',
                'chapter.*.url' => 'nullable|string|max:255',
                'chapter.*.subchapters' => 'nullable|array',
                'chapter.*.subchapters.title' => 'nullable|array',
                'chapter.*.subchapters.url' => 'nullable|array',
            ], [
                'heading.required' => 'The book heading field is required',
                'chapter.required' => 'At least one chapter is required',
                'chapter.*.title.required' => 'Each chapter must have a title',
                'chapter.*.title.max' => 'Chapter title may not be greater than 255 characters',
                'chapter.*.url.max' => 'Chapter URL may not be greater than 255 characters',
                'chapter.*.subchapters.title.*.max' => 'Subchapter title may not be greater than 255 characters',
                'chapter.*.subchapters.url.*.max' => 'Subchapter URL may not be greater than 255 characters',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $book = Book::create([
                'heading' => $req->heading,
            ]);

            foreach ($req->chapter as $chapterData) {
                $chapter = Chapter::create([
                    'book_id' => $book->id,
                    'title' => $chapterData['title'],
                    'url_link' => $chapterData['url'] ?? null,
                ]);

                if (!empty($chapterData['subchapters']['title'])) {
                    $titles = $chapterData['subchapters']['title'];
                    $urls   = $chapterData['subchapters']['url'] ?? [];

                    foreach ($titles as $index => $subTitle) {
                        Subchapter::create([
                            'chapter_id' => $chapter->id,
                            'title' => $subTitle,
                            'url_link' => $urls[$index] ?? null,
                        ]);
                    }
                }
            }

            return response(['msg' => "Save successfully"]);

        }elseif($name=="update_book"){

            $validator = \Validator::make($req->all(), [
                'heading' => 'required|string|max:255',
                'chapter' => 'required|array',
                'chapter.*.title' => 'required|string|max:255',
                'chapter.*.url' => 'nullable|string|max:255',
                'chapter.*.subchapters' => 'nullable|array',
                'chapter.*.subchapters.title' => 'nullable|array',
                'chapter.*.subchapters.url' => 'nullable|array',
            ], [
                'heading.required' => 'The book heading field is required',
                'chapter.required' => 'At least one chapter is required',
                'chapter.*.title.required' => 'Each chapter must have a title',
                'chapter.*.title.max' => 'Chapter title may not be greater than 255 characters',
                'chapter.*.url.max' => 'Chapter URL may not be greater than 255 characters',
                'chapter.*.subchapters.title.*.max' => 'Subchapter title may not be greater than 255 characters',
                'chapter.*.subchapters.url.*.max' => 'Subchapter URL may not be greater than 255 characters',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $book = Book::findOrFail($req->id);
            $book->update(['heading' => $req->heading]);

            $chapterIds = collect($req->chapter)->pluck('id')->filter()->toArray();
            $subChapterIds = [];

            foreach ($req->chapter as $chapterData) {
                if (!empty($chapterData['subchapters']['id'])) {
                    $subChapterIds = array_merge($subChapterIds, $chapterData['subchapters']['id']);
                }
            }

            // delete missing
            Chapter::where('book_id', $book->id)->whereNotIn('id', $chapterIds)->delete();
            SubChapter::whereNotIn('id', $subChapterIds)->delete();

            foreach ($req->chapter as $chapterData) {
                if (!empty($chapterData['id'])) {
                    $chapter = Chapter::findOrFail($chapterData['id']); // update
                } else {
                    $chapter = new Chapter(['book_id' => $book->id]);    // create
                }

                $chapter->title = $chapterData['title'];
                $chapter->url_link = $chapterData['url'] ?? null;
                $chapter->save();

                if (!empty($chapterData['subchapters']['title'])) {
                    foreach ($chapterData['subchapters']['title'] as $i => $title) {
                        $subId = $chapterData['subchapters']['id'][$i] ?? null;

                        if ($subId) {
                            $sub = SubChapter::findOrFail($subId); // update
                        } else {
                            $sub = new SubChapter(['chapter_id' => $chapter->id]); // create
                        }

                        $sub->title = $title;
                        $sub->url_link = $chapterData['subchapters']['url'][$i] ?? null;
                        $sub->save();
                    }
                }
            }

            return response(['msg' => "Updated successfully"]);

        }elseif($name=="delete_books"){
            $book = Book::findOrFail($req->delete_id);

            foreach ($book->chapters as $chapter) {
                $chapter->subchapters()->delete();
                $chapter->delete();
            }

            $book->delete();

            return response(['msg' => "Deleted successfully"]);
        }elseif($name=="update_change_password"){
            $validator=\Validator::make($req->all(), [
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

            $user = Auth::user();

            $random_otp = random_int(100000, 999999);
            $sav = new EmailValidationOtp;
            $sav->email = $user->email;
            $sav->otp = $random_otp;
            $sav->expiry = date('Y-m-d H:i:s', strtotime(' +15 minutes '));
            $sav->save();

            crud_log($user->id, 'Change Password','web', NULL);

            //$token = "9101215325169444760566954a2db706208a2004831df023a5fa";
            // $email = $user->email;

            // $message = "Sir, Your change password OTP is " . $random_otp . ". Please do not share this OTP with anyone.";

            // Mail::to(
            //     'websolutioninfo24@gmail.com'
            // )->send(new \App\Mail\NewUserApprovalEmail($user));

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

            return response(['msg' => "Please verify your mobile OTP no"]);

        }elseif($name=="change_password_otp_varification"){

            $user = Auth::user();

            $otp = $req->otp;

            $verify_otp = EmailValidationOtp::where('otp', $otp)->where('email',$user->email)->first();

             if (!$verify_otp) {
                return response()->json([
                    'msg' => 'Invalid OTP',
                    'status' => 'error'
                ], 403);
            }

            if ($otp == $verify_otp->otp) {
                // Check if OTP is expired
                if (Carbon::now()->lt($verify_otp->expiry)) {
                    info($req->password);
                    $user->password = Hash::make($req->password);
                    $user->save();
                    return response()->json([
                        'msg' => 'OTP verified successfully',
                        'status'=>'success'
                    ]);
                } else {
                    return response()->json([
                        'msg' => 'OTP has expired',
                        'status' => 'error'
                    ], 403);
                }
            }
        }elseif($name=="add_support_token_reply"){

            $validator=\Validator::make($req->all(), [
                'title'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = auth()->user();

            $tokenReply =new SupportTokenReply;
            $tokenReply->title = $req->title;
            $tokenReply->save();

            return response(['msg'=>"Saved Successfully"]);

        }elseif($name=="edit_support_token_reply"){

            $validator=\Validator::make($req->all(), [
                'title'=>'required',
            ]);

            if($validator->fails()){
                $errors=$validator->errors()->all();
                return response(['msg'=>$errors[0]], 422);
            }

            $user = auth()->user();

            $tokenReply = SupportTokenReply::find($req->id);
            $tokenReply->title = $req->title;
            $tokenReply->update();

            return response(['msg'=>"Updated Successfully"]);

        }elseif($name=="delete_token_reply"){
            $tokenReply = SupportTokenReply::find($req->delete_id);
            if($tokenReply){
                $tokenReply->delete();
                return response(['msg'=>"Deleted Successfully"]);
            }
        }

        return response(['msg'=>'No name argument found.'], 403);

    }

}
