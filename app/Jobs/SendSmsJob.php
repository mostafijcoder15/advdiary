<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\CaseRegistration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // $current_date = Date('d-m-Y');
        // if($current_date){
        //     $next_Date=Date('d-m-Y', strtotime('+1 days'));

        //     $result = CaseRegistration::where('next_date','>',$current_date)->where('next_date','=',$next_Date)
        //                             ->select('mobile_no')->get();
        //     $mobile_numbers = $result->pluck('mobile_no')->toArray();
        //     $send_mobile_numbers = explode(",",implode(",",$mobile_numbers));

        //     if($send_mobile_numbers[0]){
        //         $to = implode(",",$mobile_numbers);
        //         $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
        //         //$message = "Date of appearance of your next case is ". $next_Date;
        //         $message = "Sir, The next date of your case on {$next_Date}, Please attend in time Thank you, Advocate Name here, Dhaka, Any Query- 01580787173 ";
    
        //         $url = "http://api.greenweb.com.bd/api.php?json";
    
    
        //         $data= array(
        //         'to'=>"$to",
        //         'message'=>"$message",
        //         'token'=>"$token"
        //         ); 
        //         $ch = curl_init(); 
        //         curl_setopt($ch, CURLOPT_URL,$url);
        //         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        //         curl_setopt($ch, CURLOPT_ENCODING, '');
        //         curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        //         $smsresult = curl_exec($ch);
        //     }
        // }
        // // $user_id = Auth::user()->id;
        // if($current_date){
        //     $next_Date=Date('d-m-Y', strtotime('+3 days'));
           
        //     $result = CaseRegistration::where('next_date','>',$current_date)->where('next_date','=',$next_Date)
        //                                 ->select('mobile_no')->get();
        //     $mobile_numbers = $result->pluck('mobile_no')->toArray();
            
        //     $send_mobile_numbers = explode(",",implode(",",$mobile_numbers));

        //     if($send_mobile_numbers[0]){
        //         $to = implode(",",$mobile_numbers);
        //         $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
        //         //$message = "Date of appearance of your next case is ". $next_Date;
        //         $message = "Sir, The next date of your case on {$next_Date}, Please attend in time Thank you, Advocate Name here, Dhaka, Any Query- 01580787173 ";
    
        //         $url = "http://api.greenweb.com.bd/api.php?json";
    
    
        //         $data= array(
        //         'to'=>"$to",
        //         'message'=>"$message",
        //         'token'=>"$token"
        //         ); 
        //         $ch = curl_init(); 
        //         curl_setopt($ch, CURLOPT_URL,$url);
        //         curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        //         curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        //         curl_setopt($ch, CURLOPT_ENCODING, '');
        //         curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        //         curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        //         $smsresult = curl_exec($ch);
        //     }

        // }

        
    }
}