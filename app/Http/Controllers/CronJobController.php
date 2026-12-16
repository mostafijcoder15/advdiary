<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CronjobLog;
use App\Models\CaseRegistration;
use App\Models\User;
use Carbon\Carbon;
use DB;

class CronJobController extends Controller
{
    public function case_next_date_reminder(){

        $carbon =new \Carbon\Carbon;

        $current_date = date('Y-m-d');

        if($current_date){

            $next_date = date('Y-m-d', strtotime('+1 days'));
            $result = CaseRegistration::where('sms_status', 0)
                ->whereDate(
                    'next_date','>',$current_date
                )->whereDate(
                    'next_date','=',$next_date
                )->get();

            foreach($result as $row){
                $user = User::where('status', 1)
                    ->where('user_type', 1)
                    ->where('id', $row->user_id)
                    ->first();

                if (!$user || $user->current_user_pkg_id == 1) {
                    continue; // skip if no user or has package 1
                }

                $send_mobile_no = $row->mobile_no;
                if($send_mobile_no){
                    $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
                    $next_Date =date('d-m-Y', strtotime('+1 days'));
                    $name = cn($row,'client.name','');
                    $adv_phone = cn($row,'client.phone','');
                    $category = cn($row,'category.case_category','');
                    $case_number =$row->case_number;

                    // $message = "Sir, The next date of the {$category} - {$case_number} on {$next_Date}, Please attend in time. Thank you, {$name}. Any Query- {$adv_phone} ";
                    $message = "আপনার মামলা নং {$case_number} পরবর্তী তাং {$next_Date},{$name}";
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

        }

        // if($current_date){

        //     $three_next_date = date('Y-m-d', strtotime('+2 days'));

        //     $result = CaseRegistration::whereDate(
        //         'next_date','>',$current_date
        //     )->whereDate(
        //         'next_date','=',$three_next_date
        //     )->get();

        //     foreach($result as $row){
        //         $send_mobile_no = $row->mobile_no;
        //         if($send_mobile_no){
        //             $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
        //             $next_Date =date('d-m-Y', strtotime('+2 days'));
        //             $name = cn($row,'client.name','');
        //             $adv_phone = cn($row,'client.phone','');
        //             $category = cn($row,'category.case_category','');
        //             $case_number =$row->case_number;
        //             $message = "Sir, The next date of the {$category} - {$case_number} on {$next_Date}, Please attend in time. Thank you, {$name}. Any Query- {$adv_phone}";
        //             $url = "http://api.greenweb.com.bd/api.php?json";
        //             $data= array(
        //                 'to'=>"$send_mobile_no",
        //                 'message'=>"$message",
        //                 'token'=>"$token"
        //             );

        //             $ch = curl_init();
        //             curl_setopt($ch, CURLOPT_URL,$url);
        //             curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        //             curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        //             curl_setopt($ch, CURLOPT_ENCODING, '');
        //             curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        //             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        //             $smsresult = curl_exec($ch);
        //         }
        //     }

        // }

        //return res_msg('Admission proposal reminder eamil send successfully.');
        return 'Case next date send successfully.';

    }

    public function monthlyPaymentReminders(){

        $day = date('j');

        if($day == 1){
            $users = User::where([
                    ['status', 1],
                    ['user_type', 1],
                    ['monthly_payment_status', 1],
                ])
                ->whereNotNull('last_monthly_payment_date')
                //->where('last_monthly_payment_date', '!=', '')
                ->get();

            foreach($users as $user){
                // If user has package 1 → skip SMS
                if ($user->current_user_pkg_id == 1) {
                    $user->update(['banner_status' => 1]);
                    continue;
                }

                $user->update(['banner_status' => 1]);

                // For other packages → send SMS + update banner_status

                $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
                $phone = $user->phone;

                if ($phone){
                    $message = "Sir, Pay your monthly service charge by the 5th. Otherwise the NEXT DATE and CASE ENTRY options will not work";
                    $url = "http://api.greenweb.com.bd/api.php?json";
                    $data= array(
                        'to'=>"$phone",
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

                //$user->update(['banner_status' => 1]);

            }
        }elseif($day == 6){
            $currentMonth = Carbon::now()->month;
            $currentYear = Carbon::now()->year;

            User::where('status', 1)
                ->where('user_type', 1)
                ->where('monthly_payment_status', 1)
                ->whereNotNull('last_monthly_payment_date')
                //->whereRaw("last_monthly_payment_date <> ''")
                ->where(function ($query) use ($currentMonth, $currentYear) {
                    $query->whereYear('last_monthly_payment_date', '<', $currentYear)
                        ->orWhere(function ($q) use ($currentMonth, $currentYear) {
                            $q->whereYear('last_monthly_payment_date', '=', $currentYear)
                                ->whereMonth('last_monthly_payment_date', '<', $currentMonth);
                        });
                })
                ->update([
                    'monthly_payment_status' => 0
                ]);

        }


        return 'Send successfully.';
    }


    public function annualSubscriptionReminders(){

        $today = Carbon::today()->format('Y-m-d');

        // Get users whose yearly payment reminder should be sent today
        $users = User::where('status', 1)
            ->where('user_type', 1)
            ->where('new_subscriber_status', 1)
            ->where('yearly_payment_status', 0)
            ->whereDate(
                DB::raw('DATE_SUB(yearly_payment_date, INTERVAL 5 DAY)'),
                '=',
                $today
            )->get();

        foreach ($users as $user) {
            $token = "9101215325169444760566954a2db706208a2004831df023a5fa";
            $phone = $user->phone;

            $message = "Sir, please pay your annual subscription renewal fee within the next 5 days; otherwise, you will not be able to access your account.
.";

            $url = "http://api.greenweb.com.bd/api.php?json";
            $data = array(
                'to' => "$phone",
                'message' => "$message",
                'token' => "$token"
            );

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $smsresult = curl_exec($ch);
        }

        // Update status after 10 days of payment if not paid
        User::where('status', 1)
            ->where('user_type', 1)
            ->where('yearly_payment_status', 0)
            ->whereDate('yearly_payment_date', $today)
            // ->whereDate(
            //     \DB::raw('DATE_ADD(yearly_payment_date, INTERVAL 10 DAY)'),
            //     '=',
            //     $today
            // )
            ->update(['yearly_payment_status' => 1]);

        return 'Subscription reminder process completed.';
    }



}
