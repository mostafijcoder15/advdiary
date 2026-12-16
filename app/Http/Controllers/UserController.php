<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Http\Traits\fileUploadTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use App\Rules\EnglishOnly;

class UserController extends Controller
{

    use fileUploadTrait;

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $user_ref_id = Auth()->user()->id;
        $user_type = Auth()->user()->user_type;
        if($user_type == 2){
            $users = User::latest()->where('ref_id',$user_ref_id)->where('user_type',4)->get();
        }
        else if($user_type == 4){
            $users = User::latest()->where('ref_user',$user_ref_id)->where('user_type',1)->get();

        }
		else {
            $users = User::latest()->where('ref_user',$user_ref_id)->get();

        }

        return view('admin.user.index', ['users' => $users]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'reg_date' => 'required',
            'password' => 'required',
        ],[
            'name.required' => 'Name field is required.',
            'name.min' => 'Name field is minimun 3 characters.',
            'email.required' => 'Email field is required.',
            'email.unique' => 'This Email field is already exist.',
            'phone.required' => 'Phone field is required.',
            'reg_date.required' => 'Register field is required.',
            'password.required' => 'Password field is required.',
        ]);
        if($validate->fails()){
        return back()->withErrors($validate->errors())->withInput();
        }
        $user_info = Auth()->user();  // user type 1 = advocate , user type 2 = admin, user type 3=mamlakari, user type 4 = admin refarence user
        if($user_info->user_type == 1){
            $user_type = 3;
        }
        if($user_info->user_type == 2){
            $user_type = 4;
        }
        $user            = new User();
        $user->ref_id    = $user_info->id;
        $user->name      = $request->name;
        $user->email     = $request->email;
        $user->phone     = $request->phone;
        $user->address   = $request->address;
        $user->reg_date   = $request->reg_date;
        $user->password  = Hash::make($request->password);
        $user->user_type = $user_type;
        $user->status    = 1;
        $user->save();
        $notification   = ['message' => 'User has been created successfully', 'alert-type' => 'success'];
        return Redirect()->route('user.index')->with($notification);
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
        $userinfo            = User::findOrFail($id);
        return view('admin.user.edit',compact('userinfo'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'required',
            'licence_no' => ['nullable',  new EnglishOnly],
            'district_id' => 'nullable',
            'user_image' => 'nullable|mimes:jpeg,png,jpg,gif|max:1024|dimensions:min_width=100,min_height=100,max_width=500,max_height=500',
        ]);
        if($validate->fails()){
        return back()->withErrors($validate->errors())->withInput();
        }

        $user = User::where('id', $request->id)->first();

        if($request->status != null){

            $status = $request->status;
        }else{

            $status =  1;
        }



        if($request->user_image instanceof \Illuminate\Http\UploadedFile){
            delete_media($user->media_img_id);
            $media = upload_media($request->user_image);
            $user->media_img_id = $media->id;

            if(!empty($user->user_image)){
                $user->user_image = NULL;
            }
        }

        $user->title        = $request->title;
        $user->name         = $request->name;
        $user->email        = $request->email;
        $user->phone        = $request->phone;
        $user->licence_no   = $request->licence_no;
        $user->district_id  = $request->district_id;
        $user->address      = $request->address;
        $user->status       = $status;
        //$user->user_image   = $img;
        $user->save();
        $notification   = ['message' => 'User updated successfully', 'alert-type' => 'success'];
        #return Redirect()->route('user.index')->with($notification);
		 return redirect()->intended('/dashboard')->with($notification);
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

    public function userDelete($id)
    {
        User::find($id)->delete();
        return redirect()->route('user.index');
    }

    public function details($id)
    {
        $user = User::where('id',$id)->first();
        return view('admin.user.detail',compact('user'));
    }

    public function userProfile()
    {
        $user = Auth()->user();
        $districts = \DB::table('districts')->orderBy('name','ASC')->get();
        return view('admin.user.profile',compact('user','districts'));
    }

    public function referenceUserReport(Request $request)
    {
        $refUsers = User::whereIn('user_type', [2,4])->select('id','name')->get();
        return view('admin.report.referenceuserreport.index',compact('refUsers'));

    }

    public function userProfileView(){
        $user = Auth()->user();

        return view('admin.user.profile_view',compact('user'));
    }
}
