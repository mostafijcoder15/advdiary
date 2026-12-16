<?php

namespace App\Http\Controllers\Api\V1;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Helpers\ApiTokenManager;
use Karim007\LaravelBkashTokenize\Facade\BkashPaymentTokenize;
use Karim007\LaravelBkashTokenize\Facade\BkashRefundTokenize;
use App\Models\Payment;
use App\Models\UserWisePackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;


class BkashPaymentController extends Controller
{
    public function index()
    {
        // 01619777282
        // 01770618575
        // 123456
        // 12121
        return view('bkashT::bkash-payment');
    }
    public function createPayment(Request $request)
    {
        $atm = ApiTokenManager::init();
		$auth_user = $atm->user();

        $inv = invoice_no_generate();

        $requestData = [
            'intent' => 'sale',
            'mode' => '0011', // 0011 for checkout
            'payerReference' => $inv,
            'currency' => 'BDT',
            'amount' => $request->package_amount,
            'merchantInvoiceNumber' => $inv,
            'callbackURL' => config("bkash.callbackURL"),
        ];

        $response = BkashPaymentTokenize::cPayment(json_encode($requestData));

        if (isset($response['bkashURL'])) {

            $cacheKey = 'bkash_payment_' . $response['paymentID'];

            $user_package = User::where('id', $auth_user->id)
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

            // Store cache for 10 minutes
            Cache::put($cacheKey, [
                'invoice_no' => $inv,
                'paid_amount' => $request->package_amount,
                'user_id' => $auth_user->id,
                'payment_type' => $package_type,
                'package_id' => $request->package_id ?? null,
            ], now()->addMinutes(5));


            return response()->json([
                'success' => true,
                'message' => 'Payment initiated successfully',
                'bkash_url' => $response['bkashURL'],
                'payment_id' => $response['paymentID']
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['statusMessage'] ?? 'Payment initiation failed'
        ], 400);
    }



    public function createSubscriberPayment(Request $request)
    {
        $atm = ApiTokenManager::init();
		$auth_user = $atm->user();

        $inv = invoice_no_generate();

        $requestData = [
            'intent' => 'sale',
            'mode' => '0011', // 0011 for checkout
            'payerReference' => $inv,
            'currency' => 'BDT',
            'amount' => $request->subscriber_fees,
            'merchantInvoiceNumber' => $inv,
            'callbackURL' => config("bkash.callbackURL"),
        ];


        $response = BkashPaymentTokenize::cPayment(json_encode($requestData));

        if (isset($response['bkashURL'])) {

            $cacheKey = 'bkash_payment_' . $response['paymentID'];

            // Store cache for 10 minutes
            Cache::put($cacheKey, [
                'invoice_no' => $inv,
                'paid_amount' => $request->subscriber_fees,
                'user_id' => $auth_user->id,
                'payment_type' => 'new_subscriber',
                'package_id' =>  null,
            ], now()->addMinutes(5));

            return response()->json([
                'success' => true,
                'message' => 'Payment initiated successfully',
                'bkash_url' => $response['bkashURL'],
                'payment_id' => $response['paymentID']
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['statusMessage'] ?? 'Payment initiation failed'
        ], 400);
    }


    public function createMonthlyPayment(Request $request)
    {
        $atm = ApiTokenManager::init();
		$auth_user = $atm->user();

        $inv = invoice_no_generate();

        $requestData = [
            'intent' => 'sale',
            'mode' => '0011', // 0011 for checkout
            'payerReference' => $inv,
            'currency' => 'BDT',
            'amount' => $request->monthly_fees,
            'merchantInvoiceNumber' => $inv,
            'callbackURL' => config("bkash.callbackURL"),
        ];



        $response = BkashPaymentTokenize::cPayment(json_encode($requestData));

        if (isset($response['bkashURL'])) {


             $cacheKey = 'bkash_payment_' . $response['paymentID'];

             if ($auth_user && $auth_user->current_user_pkg_id == 1) {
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
                'user_id' => $auth_user->id,
                'payment_type' => $package_type, // or dynamic
                'package_id' => $auth_user->current_user_pkg_id,
            ], now()->addMinutes(5));

            return response()->json([
                'success' => true,
                'message' => 'Payment initiated successfully',
                'bkash_url' => $response['bkashURL'],
                'payment_id' => $response['paymentID']
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['statusMessage'] ?? 'Payment initiation failed'
        ], 400);
    }


    public function createYearlyPayment(Request $request)
    {
        $atm = ApiTokenManager::init();
		$auth_user = $atm->user();

        $inv = invoice_no_generate();

        $requestData = [
            'intent' => 'sale',
            'mode' => '0011', // 0011 for checkout
            'payerReference' => $inv,
            'currency' => 'BDT',
            'amount' => $request->yearly_fees,
            'merchantInvoiceNumber' => $inv,
            'callbackURL' => config("bkash.callbackURL"),
        ];

        // $payment = Payment::create([
        //     'user_id' => $auth_user->id,
        //     // 'package_id' => $auth_user->current_user_pkg_id,
        //     'payment_type' => 'yearly_subscriber',
        //     'invoice_no' => $inv,
        //     'paid_amount' => $request->yearly_fees,
        //     'payment_date' => Carbon::now()->toDateTimeString(),
        //     'status' => 'pending',
        // ]);

        $response = BkashPaymentTokenize::cPayment(json_encode($requestData));

        if (isset($response['bkashURL'])) {
            // $payment->update(['bkash_payment_id' => $response['paymentID']]);

            // session([
            //     'bkash_payment_' . $response['paymentID'] => [
            //         'invoice_no' => $inv,
            //         'paid_amount' => $request->yearly_fees,
            //         'user_id' => $auth_user->id,
            //         'payment_type' => 'yearly_subscriber', // or dynamic
            //         'package_id' => null,
            //     ]
            // ]);

            $cacheKey = 'bkash_payment_' . $response['paymentID'];

            // Store cache for 10 minutes
            Cache::put($cacheKey, [
                'invoice_no' => $inv,
                'paid_amount' => $request->yearly_fees,
                'user_id' => $auth_user->id,
                'payment_type' => 'yearly_subscriber', // or dynamic
                'package_id' => null,
            ], now()->addMinutes(5));

            return response()->json([
                'success' => true,
                'message' => 'Payment initiated successfully',
                'bkash_url' => $response['bkashURL'],
                'payment_id' => $response['paymentID']
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $response['statusMessage'] ?? 'Payment initiation failed'
        ], 400);
    }


    public function callBack22(Request $request)
    {
        $paymentID = $request->paymentID;
        $status = $request->transactionStatus;

         $sessionKey = 'bkash_payment_' . $paymentID;
        $sessionData = session($sessionKey);

        if ($status == 'Completed') {
            $response = BkashPaymentTokenize::executePayment($paymentID);

            if (!$response) {
                $response = BkashPaymentTokenize::queryPayment($paymentID);
            }

            if (isset($response['statusCode']) && $response['statusCode'] == "0000" && $response['transactionStatus'] == "Completed") {

                if ($sessionData) {
                    // Create payment record now
                    $payment = Payment::create([
                        'bkash_payment_id' => $paymentID,
                        'invoice_no' => $sessionData['invoice_no'],
                        'paid_amount' => $sessionData['paid_amount'],
                        'user_id' => $sessionData['user_id'],
                        'payment_type' => $sessionData['payment_type'],
                        'payment_date' => Carbon::now()->toDateTimeString(),
                        'package_id' => $sessionData['package_id'],
                        'status' => 'completed'
                    ]);

                    // Clear session after use
                    session()->forget($sessionKey);
                }

                $paymentSuccess = Payment::where('bkash_payment_id', $paymentID)->first();

                if($paymentSuccess && $paymentSuccess->payment_type == 'package'){

                    // info('package');

                    // $paymentSuccess->update(['status' => 'completed']);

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
                        'last_monthly_payment_date'=> Carbon::now()->toDateString(),
                    ]);

                }elseif($paymentSuccess && $paymentSuccess->payment_type == 'new_subscriber'){


                    // $paymentSuccess->update(['status' => 'completed']);

                    User::where('id',$paymentSuccess->user_id)->update([
                        'new_subscriber_status'=>1
                    ]);

                }elseif($paymentSuccess && $paymentSuccess->payment_type == 'monthly_package'){

                    // $paymentSuccess->update(['status' => 'completed']);

                    User::where('id',$paymentSuccess->user_id)->update([
                        'monthly_payment_status'=>1,
                        'last_monthly_payment_date'=> Carbon::now()->toDateString()
                    ]);
                }elseif($paymentSuccess && $paymentSuccess->payment_type == 'yearly_subscriber'){

                    $paymentSuccess->update(['status' => 'completed']);

                    User::where('id',$paymentSuccess->user_id)->update([
                        'yearly_payment_status'=>0,
                        'yearly_payment_date'=> Carbon::now()->toDateString()
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Thank you for your payment',
                    'transaction_id' => $response['trxID']
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $response['statusMessage']
            ], 400);
        } elseif ($status == 'Cancelled') {
            Payment::where('bkash_payment_id', $paymentID)->delete();
            return response()->json(['success' => false, 'message' => 'Payment canceled'], 400);
        } else {
            Payment::where('bkash_payment_id', $paymentID)->delete();
            return response()->json(['success' => false, 'message' => 'Transaction failed'], 400);
        }
    }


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
