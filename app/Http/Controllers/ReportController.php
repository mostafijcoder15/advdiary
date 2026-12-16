<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;

class ReportController extends Controller
{
     
    public function paymentReport(Request $request)
    {
        $user = \Auth::user();
        
        $users = User::where('user_type',1)->where('status',1)->orderBy('name','asc')->get();
        
        $query = Payment::query();

        // Apply filters based on user input
        if ($request->has('client_id') && !empty($request->client_id)) {
            $query->where('user_id', $request->client_id);
        }
    
        if ($request->has('payment_type') && !empty($request->payment_type)) {
            $query->where('payment_type', $request->payment_type);
        }

        if($request->from && $request->to){
            $from = date('Y-m-d', strtotime($request->from));
            $to = date('Y-m-d', strtotime($request->to));
            $query->whereDate('payment_date','>=',$from)->whereDate('payment_date','<=', $to);
        } 
    
        // Restrict results for normal users
        // if ($user->user_type == 2) {
        //     $paymentReport = $query->where('status','completed')->latest()->paginate(20);
        // } else {
        //     $paymentReport = $query->where('user_id', $user->id)->where('status','completed')->latest()->paginate(20);
        // }

        // Restrict results for normal users
        if ($user->user_type == 2) {
            $filteredQuery = $query->where('status', 'completed');
        } else {
            $filteredQuery = $query->where('user_id', $user->id)->where('status', 'completed');
        }

        // Clone before pagination for total sum
        $totalAmount = (clone $filteredQuery)->sum('paid_amount');

        // Paginate the filtered query
        $paymentReport = $filteredQuery->latest()->paginate(20);
    
        $page_sl = new \App\Helpers\PageSL($paymentReport);
    
        $data = [
            'paymentReport' => $paymentReport,
            'page_sl' => $page_sl,
            'users' => $users,
            'totalAmount' => $totalAmount,
        ]; 
         

        return view('admin.report.payment.index',$data);
    } 
    
   
    public function case_filter_report()
    {
        return view('admin.report.all_case_filtering.index');
    }
}
