<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Package;
use App\Models\UserWisePackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Rules\EnglishOnly;


class UserRegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    // public function index()
    // {
    //     return view('auth.user_register');
    // }
    public function index()
    {
        $packages = Package::where('status',1)->orderBy('case_limit','asc')->get();
        $districts = DB::table('districts')->orderBy('name','asc')->get();
        return view('auth.register_v1', compact('packages','districts'));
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
        $validate = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'phone' => [
                'required',
                'unique:users,phone',
                'regex:/^\d{11}$/'
            ],
            'licence_no' => ['nullable', 'unique:users,licence_no', new EnglishOnly],
            'district_id' => 'required',
            'address' => 'required',
            'password' => 'required',
            'captcha' => 'required|captcha',
            'terms' => 'required',
        ],[
            'name.required' => 'Name field is required.',
            'name.min' => 'Name field is minimun 3 characters.',
            'email.required' => 'Email field is required.',
            'email.unique' => 'This Email field is already exist.',
            'phone.required' => 'The phone field is required.',
            'phone.unique' => 'This phone number is already taken.',
            'phone.regex' => 'The phone number must be exactly 11 digits.',
           // 'licence_no.required' => 'The Licence No field is required.',
            'licence_no.unique' => 'This Licence No is already exist.',
            'district_id.required' => 'The district field is required.',
            'address.required' => 'Districts field is required.',
            'password.required' => 'Password field is required.',
            'captcha.captcha' => 'Invalid captcha code.',
        ]);
        if($validate->fails()){
        return back()->withErrors($validate->errors())->withInput();
        }


        // if ($validation->fails()) {
        //     return response()->json(['errors' => $validation->errors(), 'code' => 2003], 200);
        // }

        \DB::beginTransaction();

        try{

            $user = new User();
            $user->fill($request->except('password'));
            $password = Hash::make($request->password);
            $user->password = $password;
            $user->monthly_payment_status = 1;
            $user->reg_date = Carbon::now()->toDateTimeString();
            //$user->yearly_payment_date = Carbon::now()->addYear()->toDateTimeString();
            $user->current_user_pkg_id = 1;
            $user->is_package = 1;
            $user->save();

            $userPackage = new UserWisePackage;
            $userPackage->user_id = $user->id;
            $userPackage->package_id = 1;
            $userPackage->package_status = 'active';
            $userPackage->save();

            // if($userPackage){
            //     $user->update([
            //         'is_package'=>1,
            //         'current_user_pkg_id'=>$userPackage->package_id
            //     ]);
            // }


            Mail::to(
                'websolutioninfo24@gmail.com'
            )->send(new \App\Mail\NewUserApprovalEmail($user));

            \DB::commit();

            return redirect()->route('login.show')->with('success', 'You are successfully register');

        }catch (\Exception $e){
            \DB::rollBack();
            \Log::error('Registration error: ' . $e->getMessage());

            return redirect()->route('login.show')->with('error', 'An error occurred during registration. Please try again.');
        }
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
}
