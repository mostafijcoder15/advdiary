<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\ClientCategory;
use App\Models\StatusSetting;
use App\Models\CaseCategory;
use App\Models\CaseRegistration;
use App\Models\CaseNextSchedule;
use App\Models\Payment;
use App\Models\FixedForStep;
use App\Models\UserWisePackage;
use App\Models\UserFeedback;
use App\Models\CrudLog;
use App\Models\SupportToken;
use App\Models\SupportTokenComment;
use App\Models\CourtDetail;
use App\Models\District;

class AdvocateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $request->flash();
        $carbon=new \Carbon\Carbon;

        $categories = ClientCategory::where('status',1)->orderBy('client_category','ASC')->get();
        $districts = \DB::table('districts')->orderBy('name','asc')->get();
        $clients = User::where('user_type',1)->orderBy('name','asc')->get();

        $advocates = User::latest()->where('user_type',1);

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


        $advocates = $advocates->paginate(40);
        $page_sl=new \App\Helpers\PageSL($advocates);

        $data =[
            'advocates'=>$advocates,
            'categories'=>$categories,
            'districts'=>$districts,
            'clients'=>$clients,
            'page_sl'=>$page_sl,
        ];
        return view('admin.advocate.index',$data);
    }


    public function active_advocate(Request $request)
    {
        $request->flash();
        $carbon=new \Carbon\Carbon;

        $categories = ClientCategory::where('status',1)->orderBy('client_category','ASC')->get();

        $advocates = User::latest()->where('user_type',1)->where('status',1);

        if($request->search_text){
            $text = $request->search_text;
            $advocates->where(function($q) use($text){
                $q->where('name','like','%'. $text .'%');
                $q->orWhere('email', $text);
                $q->orWhere('phone', $text);
            });
        }

        if($request->category_id){
            $advocates->where('category_id', $request->category_id);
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


        $advocates = $advocates->paginate(20);
        $page_sl=new \App\Helpers\PageSL($advocates);

        $data =[
            'advocates'=>$advocates,
            'categories'=>$categories,
            'page_sl'=>$page_sl,
        ];
        return view('admin.advocate.active_advocate',$data);
    }

    public function inactive_advocate(Request $request)
    {
        $request->flash();
        $carbon=new \Carbon\Carbon;

        $categories = ClientCategory::where('status',1)->orderBy('client_category','ASC')->get();

        $advocates = User::latest()->where('user_type',1)->where('status',0);

        if($request->search_text){
            $text = $request->search_text;
            $advocates->where(function($q) use($text){
                $q->where('name','like','%'. $text .'%');
                $q->orWhere('email', $text);
                $q->orWhere('phone', $text);
            });
        }

        if($request->category_id){
            $advocates->where('category_id', $request->category_id);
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


        $advocates = $advocates->paginate(20);
        $page_sl=new \App\Helpers\PageSL($advocates);

        $data =[
            'advocates'=>$advocates,
            'categories'=>$categories,
            'page_sl'=>$page_sl,
        ];
        return view('admin.advocate.inactive_advocate',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $ref_users = User::where('user_type',4)->get();
        $categories = ClientCategory::where('status',1)->orderBy('client_category','ASC')->get();
        $districts = \DB::table('districts')->orderBy('name','asc')->get();
        return view('admin.advocate.create',compact('ref_users','categories','districts'));
    }


    public function store(Request $request)
    {

        $validate = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'category_id' => 'required',
            'district_id' => 'required',
            'password' => 'required',
        ],[
            'name.required' => 'Name field is required.',
            'name.min' => 'Name field is minimun 3 characters.',
            'email.required' => 'Email field is required.',
            'email.unique' => 'This Email field is already exist.',
            'category_id.required' => 'Category field is required.',
            'district_id.required' => 'District field is required.',
            'password.required' => 'Password field is required.',
        ]);
        if($validate->fails()){
        return back()->withErrors($validate->errors())->withInput();
        }

        // if ($validation->fails()) {
        //     return response()->json(['errors' => $validation->errors(), 'code' => 2003], 200);
        // }

        $user = new User();
        $user->fill($request->except('password','ref_user'));
        $password = Hash::make($request->password);
        $ref_user = $request->ref_user?$request->ref_user :  Auth::user()->id;
        $user->title = $request->title;
        $user->category_id = $request->category_id;
        $user->district_id = $request->district_id;
        $user->password = $password;
        $user->ref_user = $ref_user;
        $user->reg_date = now();
        $user->user_type =1;
        $user->monthly_payment_status = 1;
        $user->current_user_pkg_id = 1;
        $user->is_package = 1;
        $user->save();

        $userPackage = new UserWisePackage;
        $userPackage->user_id = $user->id;
        $userPackage->package_id = 1;
        $userPackage->package_status = 'active';
        $userPackage->save();


        $notification = ['message' => 'Advocate has been added successfully', 'alert-type' => 'success'];
        return Redirect()->route('advocate.index')->with($notification);
    }


    public function edit($id)
    {
        $ref_users = User::where('user_type',4)->get();
        $categories = ClientCategory::where('status',1)->orderBy('client_category','ASC')->get();
        $districts = \DB::table('districts')->orderBy('name','asc')->get();
        $userinfo            = User::findOrFail($id);
        return view('admin.advocate.edit',compact('userinfo','ref_users','categories','districts'));
    }

    public function update(Request $request, $id)
    {

        $user = User::where('id', $request->id)->first();
        $user->status       = $request->status;
        $user->title         = $request->title;
        $user->name         = $request->name;
        $user->phone         = $request->phone;
        $user->email        = $request->email;
        $user->category_id  = $request->category_id;
        $user->district_id  = $request->district_id;
        $user->address  = $request->address;
        $user->user_type    = 1;
        $user->ref_user     = $request->ref_user?$request->ref_user :  Auth::user()->id;;

        $user->update();
        $notification   = ['message' => 'Advocate has been Approved successfully', 'alert-type' => 'success'];
        return Redirect()->route('advocate.index')->with($notification);
    }



    public function advocateDelete($id)
    {
        $advocate = User::findOrFail($id);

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

        return redirect()->route('advocate.index');
    }

    public function details($id)
    {
        $user = User::where('id',$id)->first();

        $refuser = User::where('id',$user->ref_user)->first();
        // dd($refuser->toArray());
        return view('admin.advocate.detail',compact('user','refuser'));
    }

    // public function clientReport(Request $request)
    // {
    //     $clients = User::where('user_type',1)->where('status',1)->get();
    //     return view('admin.clientreport.index',compact('clients'));

    // }
    public function clientReport(Request $request)
    {
        $request->flash();
        $user_ref_id = Auth()->user()->id;
        $clients = User::where('user_type',1)->where('status',1)->get();
        $categories = CaseCategory::where(
            'status',1
        )->orderBy('case_category','ASC')->get();

        $case_status = StatusSetting::where('status',1)->orderBy('name','ASC')->get();

        $case_infos = CaseRegistration::latest();

        if($request->client_id && $request->category_id){
            $client_id =$request->client_id;
            $category_id =$request->category_id;
            $case_infos->where(function($q) use($client_id,$category_id){
                $q->where('user_id',$client_id);
                $q->where('category_id',$category_id);
            });

        }elseif($request->client_id) {
            $client_id =$request->client_id;
            $case_infos->where('user_id',$client_id);

        }elseif($request->category_id){
            $category_id =$request->category_id;
            $case_infos->where('category_id',$category_id);
        }

        $case_infos = $case_infos->paginate(30);
        $page_sl=new \App\Helpers\PageSL($case_infos);

        return view('admin.clientreport.index',compact('clients','case_infos','categories','case_status','page_sl'));

    }
}
