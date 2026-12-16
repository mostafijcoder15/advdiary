<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Karim007\LaravelBkashTokenize\Facade\BkashPaymentTokenize;
use Karim007\LaravelBkashTokenize\Facade\BkashRefundTokenize;
use App\Models\Payment;
use App\Models\UserWisePackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

class BkashTokenizePaymentController extends Controller
{
    public function index()
    {
        // 01619777282
        // 01770618575
        // 01929918378
        // 01877722345
        // 01770618576
        // 123456
        // 12121
        return view('bkashT::bkash-payment');
    }
    public function createPayment(Request $request)
    {

        $user = \Auth()->user();
        $inv = invoice_no_generate();
        $request['intent'] = 'sale';
        $request['mode'] = '0011'; //0011 for checkout
        $request['payerReference'] = $inv;
        $request['currency'] = 'BDT';
        $request['amount'] = $request->package_amount;
        $request['merchantInvoiceNumber'] = $inv;
        $request['callbackURL'] = config("bkash.callbackURL");


        $request_data_json = json_encode($request->all(), true);

        $response =  BkashPaymentTokenize::cPayment($request_data_json);

        if (isset($response['bkashURL'])) {

            $cacheKey = 'bkash_payment_' . $response['paymentID'];

            $user_package = User::where('id', $user->id)
                ->where('current_user_pkg_id', $request->package_id)
                ->first();

            // if($user_package){
            //     $package_type = 'monthly_package';
            // }else{
            //     $package_type = 'package';
            // }

            if ($request->package_id == 1) {
                // Special rule for Basic package
                if (!empty($user_package)) {
                    $package_type = 'basic_monthly_package';
                } else {
                    $package_type = 'basic_package';
                }
            } else {
                // Regular rule for other packages
                if ($user_package) {
                    $package_type = 'monthly_package';
                } else {
                    $package_type = 'package';
                }
            }

            Cache::put($cacheKey, [
                'invoice_no' => $inv,
                'paid_amount' => $request->package_amount,
                'user_id' => $user->id,
                'payment_type' => $package_type,
                'package_id' => $request->package_id ?? null,
            ], now()->addMinutes(5));

            return redirect()->away($response['bkashURL']);
        }
        else return redirect()->back()->with('error-alert2', $response['statusMessage']);
    }


    public function createSubscriberPayment(Request $request)
    {
        $user = \Auth()->user();
        $inv = invoice_no_generate();
        $request['intent'] = 'sale';
        $request['mode'] = '0011'; //0011 for checkout
        $request['payerReference'] = $inv;
        $request['currency'] = 'BDT';
        $request['amount'] = $request->subscriber_fees;
        $request['merchantInvoiceNumber'] = $inv;
        $request['callbackURL'] = config("bkash.callbackURL");

        // $payment = Payment::create([
        //     'user_id' => $user->id,
        //     'payment_type' => 'new_subscriber',
        //     'invoice_no' => $inv,
        //     'paid_amount' => $request->subscriber_fees,
        //     'payment_date' => Carbon::now()->toDateTimeString(),
        //     'status' => 'pending',
        // ]);


        $request_data_json = json_encode($request->all());


        $response =  BkashPaymentTokenize::cPayment($request_data_json);


        if (isset($response['bkashURL'])) {

            // $payment->update([
            //     'bkash_payment_id' => $response['paymentID'], // Save bKash PaymentID
            // ]);

            // session([
            //     'bkash_payment_' . $response['paymentID'] => [
            //         'invoice_no' => $inv,
            //         'paid_amount' => $request->subscriber_fees,
            //         'user_id' => $user->id,
            //         'payment_type' => 'new_subscriber', // or dynamic
            //         'package_id' => null,
            //     ]
            // ]);

            $cacheKey = 'bkash_payment_' . $response['paymentID'];

            // Store cache for 10 minutes
            Cache::put($cacheKey, [
                'invoice_no' => $inv,
                'paid_amount' => $request->subscriber_fees,
                'user_id' => $user->id,
                'payment_type' => 'new_subscriber',
                'package_id' =>  null,
            ], now()->addMinutes(5));

            return redirect()->away($response['bkashURL']);
        }
        else return redirect()->back()->with('error-alert2', $response['statusMessage']);
    }



    public function createMonthlyPayment(Request $request)
    {
        $user = \Auth()->user();
        $inv = invoice_no_generate();
        $request['intent'] = 'sale';
        $request['mode'] = '0011'; //0011 for checkout
        $request['payerReference'] = $inv;
        $request['currency'] = 'BDT';
        $request['amount'] = $request->monthly_fees;
        $request['merchantInvoiceNumber'] = $inv;
        $request['callbackURL'] = config("bkash.callbackURL");


        $request_data_json = json_encode($request->all());

        $response =  BkashPaymentTokenize::cPayment($request_data_json);


        if (isset($response['bkashURL'])) {

            $cacheKey = 'bkash_payment_' . $response['paymentID'];

            if ($user && $user->current_user_pkg_id == 1) {
                // Special rule for Basic package
                $package_type = 'basic_monthly_package';
            } else {
                // Regular rule for other packages
                $package_type = 'monthly_package';
            }

            // Store cache for 5 minutes
            Cache::put($cacheKey, [
                'invoice_no' => $inv,
                'paid_amount' => $request->monthly_fees,
                'user_id' => $user->id,
                'payment_type' => $package_type, // or dynamic
                'package_id' => $user->current_user_pkg_id,
            ], now()->addMinutes(5));

            return redirect()->away($response['bkashURL']);
        }
        else return redirect()->back()->with('error-alert2', $response['statusMessage']);
    }


    public function createYearlyPayment(Request $request)
    {
        $user = \Auth()->user();
        $inv = invoice_no_generate();
        $request['intent'] = 'sale';
        $request['mode'] = '0011'; //0011 for checkout
        $request['payerReference'] = $inv;
        $request['currency'] = 'BDT';
        $request['amount'] = $request->yearly_fees;
        $request['merchantInvoiceNumber'] = $inv;
        $request['callbackURL'] = config("bkash.callbackURL");

        // $payment = Payment::create([
        //     'user_id' => $user->id,
        //     // 'package_id' => $auth_user->current_user_pkg_id,
        //     'payment_type' => 'yearly_subscriber',
        //     'invoice_no' => $inv,
        //     'paid_amount' => $request->yearly_fees,
        //     'payment_date' => Carbon::now()->toDateTimeString(),
        //     'status' => 'pending',
        // ]);


        $request_data_json = json_encode($request->all());


        $response =  BkashPaymentTokenize::cPayment($request_data_json);


        if (isset($response['bkashURL'])) {

            // $payment->update([
            //     'bkash_payment_id' => $response['paymentID'], // Save bKash PaymentID
            // ]);
            // session([
            //     'bkash_payment_' . $response['paymentID'] => [
            //         'invoice_no' => $inv,
            //         'paid_amount' => $request->yearly_fees,
            //         'user_id' => $user->id,
            //         'payment_type' => 'yearly_subscriber', // or dynamic
            //         'package_id' => null,
            //     ]
            // ]);

            $cacheKey = 'bkash_payment_' . $response['paymentID'];

            // Store cache for 10 minutes
            Cache::put($cacheKey, [
                'invoice_no' => $inv,
                'paid_amount' => $request->yearly_fees,
                'user_id' => $user->id,
                'payment_type' => 'yearly_subscriber', // or dynamic
                'package_id' => null,
            ], now()->addMinutes(5));

            return redirect()->away($response['bkashURL']);
        }
        else return redirect()->back()->with('error-alert2', $response['statusMessage']);
    }



    public function callBack(Request $request)
    {
        //callback request params
        // paymentID=your_payment_id&status=success&apiVersion=1.2.0-beta
        //using paymentID find the account number for sending params

        $paymentID = $request->paymentID; // From bKash
        $status = $request->transactionStatus;


        $cacheKey = 'bkash_payment_' . $paymentID;
        $cacheData = Cache::get($cacheKey);

        if ($request->status == 'success'){
            $response = BkashPaymentTokenize::executePayment($paymentID);


            //$response = BkashPaymentTokenize::executePayment($paymentID, 1); //last parameter is your account number for multi account its like, 1,2,3,4,cont..
            if (!$response){ //if executePayment payment not found call queryPayment
                $response = BkashPaymentTokenize::queryPayment($paymentID);

                //$response = BkashPaymentTokenize::queryPayment($request->paymentID,1); //last parameter is your account number for multi account its like, 1,2,3,4,cont..
            }

            if (isset($response['statusCode']) && $response['statusCode'] == "0000" && $response['transactionStatus'] == "Completed") {
                /*
                 * for refund need to store
                 * paymentID and trxID
                 * */

                 //info($cacheData);
                  if ($cacheData) {
                    // Create payment record now
                     $payment = Payment::create([
                            'bkash_payment_id' => $paymentID,
                            'invoice_no' => $cacheData['invoice_no'],
                            'paid_amount' => $cacheData['paid_amount'],
                            'user_id' => $cacheData['user_id'],
                            'payment_type' => $cacheData['payment_type'],
                            'payment_date' => Carbon::now()->toDateTimeString(),
                            'package_id' => $cacheData['package_id'],
                            'status' => 'completed'
                        ]);

                    // Clear session after use

                    Cache::forget($cacheKey);
                }

                $paymentSuccess = Payment::where('bkash_payment_id', $paymentID)->first();

                if($paymentSuccess && $paymentSuccess->payment_type == 'basic_package'){

                    UserWisePackage::where('user_id',$paymentSuccess->user_id)
                    ->where('package_status','active')
                    ->update(['package_status'=>'expired']);

                    $userPackage = UserWisePackage::create([
                        'user_id' => $paymentSuccess->user_id,
                        'package_id' => $paymentSuccess->package_id,
                        'package_status' => 'active', // Set new package to active
                    ]);

                    User::where('id',$paymentSuccess->user_id)->update([
                        'is_package'=>1,
                        'current_user_pkg_id' => 1,
                        'is_payment'=>1,
                        'current_payment_id'=>$paymentSuccess->id,
                        'monthly_payment_status'=>1,
                        'banner_status'=>0,
                        'last_monthly_payment_date'=> Carbon::now()->toDateString(),
                    ]);

                }elseif($paymentSuccess && $paymentSuccess->payment_type == 'package'){

                    UserWisePackage::where('user_id',$paymentSuccess->user_id)
                    ->where('package_status','active')
                    ->update(['package_status'=>'expired']);

                    $userPackage = UserWisePackage::create([
                        'user_id' => $paymentSuccess->user_id,
                        'package_id' => $paymentSuccess->package_id,
                        'package_status' => 'active', // Set new package to active
                    ]);


                    User::where('id',$paymentSuccess->user_id)->update([
                        'is_package'=>1,
                        'current_user_pkg_id'=>$userPackage->package_id,
                        'is_payment'=>1,
                        'current_payment_id'=>$paymentSuccess->id,
                        'monthly_payment_status'=>1,
                        'banner_status'=>0,
                        'last_monthly_payment_date'=> Carbon::now()->toDateString(),
                    ]);

                }elseif($paymentSuccess && $paymentSuccess->payment_type == 'new_subscriber'){ 

                    User::where('id',$paymentSuccess->user_id)->update([
                        'new_subscriber_status'=>1,
                        'new_subscription_date'=> Carbon::now()->toDateString(),
                        'yearly_payment_date'  => Carbon::now()->addYear()->toDateTimeString()
                    ]);

                }elseif($paymentSuccess && $paymentSuccess->payment_type == 'basic_monthly_package'){

                    User::where('id',$paymentSuccess->user_id)->update([
                        'current_user_pkg_id'=>$paymentSuccess->package_id,
                        'current_payment_id'=>$paymentSuccess->id,
                        'monthly_payment_status'=>1,
                        'banner_status'=>0,
                        'last_monthly_payment_date'=> Carbon::now()->toDateString()
                    ]);
                }elseif($paymentSuccess && $paymentSuccess->payment_type == 'monthly_package'){

                    User::where('id',$paymentSuccess->user_id)->update([
                        'current_user_pkg_id'=>$paymentSuccess->package_id,
                        'current_payment_id'=>$paymentSuccess->id,
                        'monthly_payment_status'=>1,
                        'banner_status'=>0,
                        'last_monthly_payment_date'=> Carbon::now()->toDateString()
                    ]);

                }elseif($paymentSuccess && $paymentSuccess->payment_type == 'yearly_subscriber'){

                    $user = User::find($paymentSuccess->user_id);
                    $nextExpiry = Carbon::parse($user->yearly_payment_date)->addYear();

                    $user->update([
                        'yearly_payment_status'=>0,
                        'yearly_payment_date'=> $nextExpiry,
                    ]);
                }


                return BkashPaymentTokenize::success('Thank you for your payment', $response['trxID']);
            }
            //return BkashPaymentTokenize::failure($response['statusMessage']);

            if (isset($response['statusMessage'])) {
                return BkashPaymentTokenize::failure($response['statusMessage']);
            } else {
                return BkashPaymentTokenize::failure('Payment failed, but no error message was returned.');
            }

        }else if ($request->status == 'cancel'){
            // info($request->status);
            Payment::where('bkash_payment_id', $paymentID)->delete();
            return BkashPaymentTokenize::cancel('Your payment is canceled');
        }else{
            Payment::where('bkash_payment_id', $paymentID)->delete();
            return BkashPaymentTokenize::failure('Your transaction is failed');
        }
    }



    // public function callBackSubscriper(Request $request)
    // {

    //     $paymentID = $request->paymentID; // From bKash
    //     $status = $request->transactionStatus;

    //     if ($request->status == 'success'){
    //         $response = BkashPaymentTokenize::executePayment($paymentID);

    //         if (!$response){ //if executePayment payment not found call queryPayment
    //             $response = BkashPaymentTokenize::queryPayment($paymentID);

    //             //$response = BkashPaymentTokenize::queryPayment($request->paymentID,1); //last parameter is your account number for multi account its like, 1,2,3,4,cont..
    //         }

    //         if (isset($response['statusCode']) && $response['statusCode'] == "0000" && $response['transactionStatus'] == "Completed") {
    //             /*
    //              * for refund need to store
    //              * paymentID and trxID
    //              * */
    //             $paymentSuccess = Payment::where('bkash_payment_id', $paymentID)->first();
    //             $paymentSuccess->update(['status' => 'completed']);

    //             User::where('id',$paymentSuccess->user_id)->update([
    //                 'new_subscriber_status'=>1
    //             ]);

    //             return BkashPaymentTokenize::success('Thank you for your payment', $response['trxID']);
    //         }
    //         return BkashPaymentTokenize::failure($response['statusMessage']);
    //     }else if ($request->status == 'cancel'){

    //         $cancelPayment = Payment::where('bkash_payment_id', $paymentID)->first();
    //         $cancelPayment->delete();

    //         return BkashPaymentTokenize::cancel('Your payment is canceled');

    //     }else{

    //         $cancelPayment = Payment::where('bkash_payment_id', $paymentID)->first();
    //         $cancelPayment->delete();

    //         return BkashPaymentTokenize::failure('Your transaction is failed');
    //     }
    // }


    public function searchTnx($trxID)
    {
        //response
        return BkashPaymentTokenize::searchTransaction($trxID);
        //return BkashPaymentTokenize::searchTransaction($trxID,1); //last parameter is your account number for multi account its like, 1,2,3,4,cont..
    }

    public function refund(Request $request)
    {
        $paymentID='Your payment id';
        $trxID='your transaction no';
        $amount=5;
        $reason='this is test reason';
        $sku='abc';
        //response
        return BkashRefundTokenize::refund($paymentID,$trxID,$amount,$reason,$sku);
        //return BkashRefundTokenize::refund($paymentID,$trxID,$amount,$reason,$sku, 1); //last parameter is your account number for multi account its like, 1,2,3,4,cont..
    }
    public function refundStatus(Request $request)
    {
        $paymentID='Your payment id';
        $trxID='your transaction no';
        return BkashRefundTokenize::refundStatus($paymentID,$trxID);
        //return BkashRefundTokenize::refundStatus($paymentID,$trxID, 1); //last parameter is your account number for multi account its like, 1,2,3,4,cont..
    }
}
