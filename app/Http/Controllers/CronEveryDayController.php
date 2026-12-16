<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CaseRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CronEveryDayController extends Controller
{
    // public function index()
    // {
    //     return view('admin.cron.everyday');
    // }


    // public function cronGenerate(Request $request)
    // {
    //     // $current_date = date('Y-m-d');
    //     // $user_id = Auth::user()->id;
    //     // if($request->sms =="day"){
    //     //     $next_Date=date('Y-m-d', strtotime('+1 days'));
    //     //     $next_date =date('d-m-Y', strtotime('+1 days'));

    //     //     $result = CaseRegistration::whereDate('next_date','>',$current_date)->whereDate('next_date','=',$next_Date)
    //     //                             ->where('user_id',$user_id)->select('mobile_no')->get();
    //     //     $mobile_numbers = $result->pluck('mobile_no')->toArray();
    //     //     $send_mobile_numbers = explode(",",implode(",",$mobile_numbers));

    //     // }else{
    //     //     $next_Date=Date('Y-m-d', strtotime('+2 days'));
    //     //     $next_date =date('d-m-Y', strtotime('+2 days'));

    //     //     $result = CaseRegistration::whereDate('next_date','>',$current_date)->whereDate('next_date','=',$next_Date)
    //     //                                 ->where('user_id',$user_id)->select('mobile_no')->get();
    //     //     $mobile_numbers = $result->pluck('mobile_no')->toArray();

    //     //     $send_mobile_numbers = explode(",",implode(",",$mobile_numbers));

    //     // }

    //     // $balance =  "http://api.greenweb.com.bd/g_api.php?token=9101215325169444760566954a2db706208a2004831df023a5fa&balance";
    //     // $rate = "http://api.greenweb.com.bd/g_api.php?token=9101215325169444760566954a2db706208a2004831df023a5fa&rate";
    //     // $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
    //     // $data= array(
    //     //     'token'=>"$token"
    //     //     );
    //     // $ch = curl_init();
    //     // curl_setopt($ch, CURLOPT_URL,$balance);
    //     // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    //     // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    //     // curl_setopt($ch, CURLOPT_ENCODING, '');
    //     // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    //     // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     // $smsresult = curl_exec($ch);

    //     // if($send_mobile_numbers[0]){
    //     //     $to = implode(",",$mobile_numbers);
    //     //     $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
    //     //     //$message = "Date of appearance of your next case is ". $next_Date;

    //     //     $message = "Sir, The next date of your case on {$next_date}, Please attend in time Thank you, Advocate Name here, Dhaka, Any Query- 01580787173 ";

    //     //     $url = "http://api.greenweb.com.bd/api.php?json";


    //     //     $data= array(
    //     //     'to'=>"$to",
    //     //     'message'=>"$message",
    //     //     'token'=>"$token"
    //     //     );
    //     //     // $ch = curl_init();
    //     //     // curl_setopt($ch, CURLOPT_URL,$url);
    //     //     // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    //     //     // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    //     //     // curl_setopt($ch, CURLOPT_ENCODING, '');
    //     //     // curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    //     //     // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //     //     // $smsresult = curl_exec($ch);

    //     //     $notification   = ['message' => 'Message Send successfully', 'alert-type' => 'success'];
    //     //     return Redirect()->back()->with($notification);
    //     // }else{
    //     //     $notification   = ['message' => 'Client Not Found', 'alert-type' => 'info'];
    //     //     return Redirect()->back()->with($notification);
    //     // }

    // }
}
