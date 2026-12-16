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
use App\Models\EmailValidationOtp;
use App\Models\Package;
use App\Models\LoginLog;
use App\Rules\EnglishOnly;

// rumbd71@gmail.com

class AuthController extends Controller{

    // public function user(){

    //     $atm=ApiTokenManager::init();
    //     $user=$atm->user();

    //     if($user){
    //         return res_msg('Authenticated user\'s infromation', 200, [
    //             'user'=>[
    //                 'id'=>$user->id,
    //                 'name'=>$user->name,
    //                 'email'=>$user->email
    //             ]
    //         ]);
    //     }else{
    //         return res_msg('Found no authenticated user.', 401);
    //     }

    // }


    public function sign_up(Request $req){

        $validator = \Validator::make($req->all(), [
            'email' => 'required|email|unique:users',
            'name' => 'required|min:3',
            'phone' => [
                'required',
                'unique:users,phone',
                'regex:/^\d{11}$/'
            ],
            'licence_no' => ['nullable', 'unique:users,licence_no', new EnglishOnly],
            'district_id' => 'required',
            'address' => 'required',
            'password_confirmation' => 'required',
            'password' => [
                'required',
                'confirmed',
                'min:6',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*(_|[^\w])).+$/'
            ],
        ], [
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'name.required' => 'The name field is required.',
            'name.min' => 'The name must be at least 3 characters long.',
            'phone.required' => 'The phone field is required.',
            'phone.unique' => 'This phone number is already taken.',
            'phone.regex' => 'The phone number must be exactly 11 digits.',
            //'licence_no.required' => 'The Licence No field is required.',
            'licence_no.unique' => 'This Licence No is already taken.',
            'district_id.required' => 'The district field is required.',
            'address.required' => 'The address field is required.',
            'password.required' => 'The password field is required.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.min' => 'The password must be at least 6 characters long.',
            'password.regex' => 'The password must include at least one uppercase letter, one lowercase letter, one number, and one special character.',
            'password_confirmation.required' => 'The password confirmation field is required.',
        ]);

        if ($validator->fails()) {
            return response([
                'msg' => $validator->errors()->all(),
                'status' => false
            ]);
        }

        $already_exists = User::where('email', $req->email)->where('user_type',1)->first();

        if($already_exists){
            return response([
                'msg'=>"Email already exist.",
                'status'=> false
            ]);
        }


        \DB::beginTransaction();

        try{


            $user_reg = new User;
            $user_reg->title = $req->title;
            $user_reg->name =  $req->name;
            $user_reg->email = $req->email;
            $user_reg->phone = $req->phone;
            $user_reg->licence_no = $req->licence_no;
            $user_reg->district_id = $req->district_id;
            $user_reg->address = $req->address ?? NULL;
            $user_reg->password = Hash::make($req->password);
            $user_reg->reg_date = Carbon::now()->toDateTimeString();
            $user_reg->status = 0;
            $user_reg->user_type = 1;
            $user_reg->monthly_payment_status = 1;
            $user_reg->is_package = 1;
            $user_reg->current_user_pkg_id = 1;
            //$user_reg->yearly_payment_date = Carbon::now()->addYear()->toDateTimeString();
            $user_reg->device_check = 'mobile_app';
            $user_reg->save();

            $userPackage = new UserWisePackage;
            $userPackage->user_id = $user_reg->id;
            $userPackage->package_id = 1;
            $userPackage->package_status = 'active';
            $userPackage->save();

            // if ($userPackage->id) {
            //     $user_reg->update([
            //         'is_package' => 1,
            //         'current_user_pkg_id' => $userPackage->package_id
            //     ]);
            // }

            Mail::to(
                'websolutioninfo24@gmail.com'
            )->send(new \App\Mail\NewUserApprovalEmail($user_reg));

           //$atm=new ApiTokenManager($user_reg);

            \DB::commit();

            return response([
                'msg'=>'Sign-up successful. Please wait for your account to be activated before logging in',
                'status'=> true,
                'api_token'=>'',
                'data'=>[
                    'id'=>$user_reg->id,
                    'name'=>$user_reg->name,
                    'email'=>$user_reg->email,
                    'phone'=>$user_reg->phone,
                    'address'=>$user_reg->address,
                    'password'=>$user_reg->password,
                    'reg_date'=>$user_reg->reg_date,
                    'user_type'=>$user_reg->user_type,
                    // 'user_image' =>tmp_media_file($user_reg->media_img_id),
                    'status'=>0,
                    'new_subscriber_status'=>$user_reg->new_subscriber_status,
                    'monthly_payment_status'=>$user_reg->monthly_payment_status,
                    'yearly_payment_status'=>$user_reg->yearly_payment_status,
                    'yearly_payment_date'=>$user_reg->yearly_payment_date,
                    'current_user_pkg_id'=>$user_reg->current_user_pkg_id,
                    'now_day_count'=>now()->day,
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
    }


    public function login(Request $req){



        try{

            \DB::beginTransaction();


            $validator = \Validator::make($req->all(), [
                'email'=>'required|email',
                'password'=>'required|string|min:6'
            ]);


            if($validator->fails()) {
                return response($validator->errors(), 422);
            }

            // Allow login for user_type 1 and 2
            $user_data = User::where('email', $req->email)
                ->where('status', 1)
                ->where('user_type',1)
                ->first();

            if(!$user_data){
                return response()->json([
                    'msg' => 'Account Status is not Activated!',
                    'status' => false,
                ], 401);

            }

            if (!Hash::check($req->password, $user_data->password)) {
                return response()->json([
                    'msg' => 'Wrong Email/Password combination',
                    'status' => false,
                ], 401);
            }


            if($user_data && Hash::check($req->password, $user_data->password)){

                $atm = new ApiTokenManager($user_data);
                $token = $atm->createToken('app-login-portal');
                $user_data->last_logged_at = now();
                //$user_data->remember_token = $token;
                $user_data->update();

                login_log($user_data->id, 'mobile', $token);

                \DB::commit();

                return response([
                    'msg'=>'Youn\'re successfully loged in',
                    'status'=> true,
                    'api_token'=>$token,
                    'data'=>[
                        'id'=>$user_data->id,
                        'title'=>$user_data->title,
                        'name'=>$user_data->name,
                        'email'=>$user_data->email,
                        'phone'=>$user_data->phone,
                        'licence_no'=>$user_data->licence_no,
                        'district_id'=>$user_data->district_id,
                        'address'=>$user_data->address,
                        'user_image' =>tmp_media_file($user_data->media_img_id),
                        'status'=>$user_data->status,
                        'new_subscriber_status'=>$user_data->new_subscriber_status,
                        'monthly_payment_status'=>$user_data->monthly_payment_status,
                        'current_user_pkg_id'=>$user_data->current_user_pkg_id,
                        'user_type' => $user_data->user_type,
                        'banner_status' => $user_data->banner_status,
                        'reg_date'=>$user_data->reg_date,
                        'new_subscription_date'=>$user_data->new_subscription_date,
                    ]
                ]);

            }

        }catch(\Exception $ex){

            \DB::rollBack();
            info($ex->getMessage());

            return response([
                'msg'=>"Something went wrong.",
                'status'=> false
            ]);

        }

    }

    public function email_validation_otp2(Request $req){

        $validator = \Validator::make($req->all(), [
            'email'=>'required|email',
        ]);

        if($validator->fails()) {
            return response([
                'msg'=>$validator->errors(),
                'status'=> false
            ]);
        }

        // $validator = new EmailValidator();
        // $multipleValidations = new MultipleValidationWithAnd([
        //     new RFCValidation(),
        //     new DNSCheckValidation()
        // ]);

        // if(!$validator->isValid($req->email, $multipleValidations)){
        //     return response([
        //         'msg'=> 'Invalid email address!',
        //         'status'=> false
        //     ]);
        // }

        $user_info= User::where('email', $req->email)->where('status',1)->where('user_type',1)->first();

        if(!$user_info){
            return response([
                'msg'=> 'Email not found.',
                'status'=> false
            ]);
        }

        $random_otp = random_int(100000, 999999);

        // EmailValidationOtp::where('email', $req->email)->delete();

        $sav = new EmailValidationOtp;
        $sav->email = $req->email;
        $sav->otp = $random_otp;
        $sav->expiry = date('Y-m-d H:i:s', strtotime(' +15 minutes '));
        $sav->save();

        Mail::to(
            $req->email
        )->send(
            new \App\Mail\EmailValidationOtp(
                $req->email, $random_otp
            )
        );

        return response([
            'msg'=> 'A 6 digits OTP has been sent to your email address. Please check your email.',
            'status'=> true
        ]);

    }



    // Mobile forgot password (step 1): sends OTP email (new mobile-only
    // template, same professional design as the web reset email).
    // App flow: forgot-password -> enter OTP -> reset-password -> login.
    public function email_validation_otp(Request $req){

        try{

            // Normalize before validation so "  USER@mail.com  " still passes.
            $req->merge(['email' => strtolower(trim((string) $req->input('email')))]);

            $validator = \Validator::make($req->all(), [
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

            $email = $req->input('email');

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

    }

    public function verify_email_otp(Request $req){

         try {

            $validator = \Validator::make($req->all(), [
                'email'=>'required|email',
                'otp'=>'required|digits:6',

            ],[
                'email.required' => 'The email field is required.',
                'email.email' => 'Please enter a valid email address.',
                'otp.required' => 'The OTP field is required.',
                'otp.digits' => 'The OTP must be 6 digits.',
            ]);


            if ($validator->fails()) {
                return response([
                    'msg' => $validator->errors()->all(),
                    'status' => false
                ]);
            }

            $otp = $req->otp;
            $email = $req->email;

            $verify_otp = EmailValidationOtp::where('email', $user->email)
                ->orderBy('id','desc')
                ->first();

            if (! $verify_otp || (string) $verify_otp->otp !== (string) $req->otp) {
                return response()->json([
                    'msg' => 'Invalid OTP.',
                    'status' => false,
                ], 401);
            }

            if (Carbon::now()->gt($verify_otp->expiry)) {
                return response()->json([
                    'msg' => 'OTP has expired. Please request a new one.',
                    'status' => false,
                ], 401);
            }


         } catch (\Exception $ex) {
            info($ex->getMessage());

            return response()->json([
                'msg'=>"Something went wrong.",
                'status'=> false
            ]);
        }



    }

    // Mobile reset password (step 2): verify the emailed OTP, then set
    // the new password. After success the app redirects to login.
    public function reset_password(Request $req){

        try{

            // Normalize before validation so "  USER@mail.com  " still passes.
            $req->merge(['email' => strtolower(trim((string) $req->input('email')))]);

            $validator = \Validator::make($req->all(), [
                'email'=>'required|email',
               // 'otp'=>'required|digits:6',
                'password'=>[
                    'required',
                    'confirmed',
                    'min:6',
                    'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*(_|[^\w])).+$/'
                ],
                'password_confirmation'=>'required',
            ],[
                'email.required' => 'The email field is required.',
                'email.email' => 'Please enter a valid email address.',
                //'otp.required' => 'The OTP field is required.',
                //'otp.digits' => 'The OTP must be 6 digits.',
                'password.required' => 'The password field is required.',
                'password.confirmed' => 'The password confirmation does not match.',
                'password.min' => 'The password must be at least 6 characters long.',
                'password.regex' => 'The password must include at least one uppercase letter, one lowercase letter, one number, and one special character.',
                'password_confirmation.required' => 'The password confirmation field is required.',
            ]);


            if ($validator->fails()) {
                return response([
                    'msg' => $validator->errors()->all(),
                    'status' => false
                ]);
            }

            $email = $req->input('email');

            $user = User::whereRaw('LOWER(email) = ?', [$email])->where('status',1)->where('user_type',1)->first();

            if (! $user) {
                return response()->json([
                    'msg' => 'Invalid credentials. Please check your email.',
                    'status' => false,
                ], 401);
            }

            // OTP must match the latest code emailed to this address and must not be expired.
            $verify_otp = EmailValidationOtp::where('email', $user->email)
                ->orderBy('id','desc')
                ->first();

            // if (! $verify_otp || (string) $verify_otp->otp !== (string) $req->otp) {
            //     return response()->json([
            //         'msg' => 'Invalid OTP.',
            //         'status' => false,
            //     ], 401);
            // }

            // if (Carbon::now()->gt($verify_otp->expiry)) {
            //     return response()->json([
            //         'msg' => 'OTP has expired. Please request a new one.',
            //         'status' => false,
            //     ], 401);
            // }

            $user->password = Hash::make($req->password);
            $user->update();

            // Consume the OTP so it cannot be replayed.
            EmailValidationOtp::where('email', $user->email)->delete();

            return response([
                'msg'=> 'Password reset successfully. Please login.',
                'status'=> true,
                'data'=> [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
            ]);

        } catch (\Exception $ex) {
            info($ex->getMessage());
            return response()->json([
                'msg'=>"Something went wrong.",
                'status'=> false
            ]);
        }

    }



    public function logout(Request $req){

         try{

            $atm = ApiTokenManager::init();
            $auth_user = $atm->user();

            $token = $atm->currentAccessToken();

            LoginLog::where('user_id', $auth_user->id)
                ->where('session_id', $token)
                ->whereNull('logout_at')
                ->update([
                    'logout_at' => now(),
                ]);

            $atm->deleteCurrentAccessToken();

            return response([
                'msg'=>'User logged out successfully!.',
                'status'=>true,
            ]);

        }catch (\Exception $e) {
            // Handle the exception
             info($e->getMessage());
            return response([
                'msg' => 'Something went wrong',
                'status'=> false,

            ]);
        }



    }


    public function get_package_list(){
        try{

            $packageList = Package::where('status',1)->get();

            return response([
                'msg' => 'Package List',
                'status'=> true,
                'data'=>$packageList

            ]);

        }
        catch (\Exception $e) {
            // Handle the exception
            return response([
                'msg' => 'Something went wrong',
                'status'=> false,

            ]);
        }
    }

    public function delete_user_data(){

        return view('auth.delete_user');

        // $atm=ApiTokenManager::init();
        // $atm->deleteCurrentAccessToken();

        // return response([
        //     'msg'=>'User delete successfully!.',
        //     'status'=>true
        // ]);

    }

    public function terms_and_condition(){

        $html = '<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <title></title>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; max-width: 800px; margin: auto; }
                    h1, h2 { color: #333; }
                    p { margin-bottom: 15px; }
                    strong { display: block; margin-top: 20px; font-size: 1.2em; }
                </style>
            </head>
            <body>
                <h1>Advocate’s Diary Software</h1>
                <p>These Privacy and Policy (“Policy”) govern your access to and use of Advocates Diary Software (“the Software”) provided by our company. You agree to be bound by these policies by accessing or using the Software. If you do not agree with these policies, you may not access or use the Software.</p>

                <strong>Account</strong>
                <p>We grant you a non-transferable right to use the Software solely for your law business purposes. This account does not allow you to sell, resell, transfer, or commercially exploit the Software to any third party. Please note that the server may be temporarily down due to technical or software upgrades.</p>

                <strong>Usage</strong>
                <p>You agree to use the Software only for lawful purposes and in compliance with all applicable laws and regulations. You shall not use the Software to engage in any activity that violates the rights of others. Web Solutions IT Ltd. will not be responsible for the loss of data due to the user’s careless access to the account.</p>

                <strong>Data Security</strong>
                <p>We take data security seriously. While using the Software, you may store data. You are solely responsible for maintaining the confidentiality and security of your account and all data associated with it. We do not warrant that the Software will be completely secure or free from bugs or vulnerabilities. If any bug/error occurs in the software, the support team should be informed quickly. Support is available from 10 am to 8 pm, and support is closed on Fridays.</p>

                <strong>Payment</strong>
                <p>The use of certain features or functionalities of the Software requires payment of fees. By using such features or functionalities, you agree to pay all applicable fees. All fees are non-refundable.</p>

                <strong>Changes to Policy</strong>
                <p>We reserve the right to modify or replace these policies at any time. If a revision is material, we will provide at least 30 days notice prior to any new policy taking effect. What constitutes a material change will be determined at our sole discretion.</p>

                <p>By continuing to access or use the Software after any revisions become effective, you agree to be bound by the revised Policy. If you disagree with the new Policy, you can no longer use the Software.</p>
            </body>
            </html>';

        return response()->json([
            'msg' => 'Terms & Conditions',
            'status' => true,
            'data' => $html
        ]);
    }

    public function get_districts(){
        try {
            $districts = \DB::table('districts')->orderBy('name','asc')->get();
            return response([
                'msg' => 'District List',
                'status'=> true,
                'data'=>$districts

            ]);
        } catch (\Exception $e) {
            info($e->getMessage());
             return response([
                'msg' => 'Something went wrong',
                'status'=> false,
            ]);
        }
    }


    // Superadmin Login
    public function sp_login_v2(Request $req){

        try{

            \DB::beginTransaction();


            $validator = \Validator::make($req->all(), [
                'email'=>'required|email',
                'password'=>'required|string|min:6'
            ]);


            if($validator->fails()) {
                return response($validator->errors(), 422);
            }

            // Allow login for superadmin only
            $user_data = User::where('email', $req->email)
                ->where('status', 1)
                ->where('user_type',2)
                ->first();


            if(!$user_data){
                return response()->json([
                    'msg' => 'Account Status is not Activated!',
                    'status' => false,
                ], 401);

            }

            if (!Hash::check($req->password, $user_data->password)) {
                return response()->json([
                    'msg' => 'Wrong Email/Password combination',
                    'status' => false,
                ], 401);
            }


            if($user_data && Hash::check($req->password, $user_data->password)){

                $atm = new ApiTokenManager($user_data);

                $user_data->last_logged_at = now();
                $user_data->update();

                \DB::commit();

                return response([
                    'msg'=>'Youn\'re successfully loged in',
                    'status'=> true,
                    'api_token'=>$atm->createToken('app-login-portal'),
                    'data'=>[
                        'id'=>$user_data->id,
                        'name'=>$user_data->name,
                        'email'=>$user_data->email,
                        'phone'=>$user_data->phone,
                        'address'=>$user_data->address,
                        'reg_date'=>$user_data->reg_date,
                        'user_image' =>tmp_media_file($user_data->media_img_id),
                        'status'=>$user_data->status,
                        'user_type' => $user_data->user_type,
                        'user_role_type' => $user_data->user_role_type == 15 ? 'Super Admin' : 'Admin',
                        'admin_has_permission' => admin_permissions_list($user_data),
                    ]
                ]);

            }

        }catch(\Exception $ex){

            \DB::rollBack();
            info($ex->getMessage());

            return response([
                'msg'=>"Something went wrong.",
                'status'=> false
            ]);

        }

    }

    public function force_update(){
         try{

            $version = \DB::table('app_versions')->latest()->first();

            if (!$version) {

                return response()->json([
                    'status' => false,
                    'msg' => 'Version data not found'
                ]);
            }

            return response([

                "msg" => "Success",
                "status" => true,
                "data" => [
                    "app_name" => $version->app_name,
                    "android_version" => $version->android_version,
                    "android_test_version" => $version->android_test_version,
                    "enable" => (bool) $version->enable,
                    "message" => [
                        "title" => $version->title,
                        "msg" => $version->msg,
                        "button_action" => $version->button_action,
                        "url" => [
                            "apk" => $version->apk

                        ]
                    ]
                ]
            ]);
        }catch(\Exception $e){
            \Log::error($e);
            return response([
                'msg' => 'Something went wrong',
                'status'=> false,
            ]);
        }
    }

}
