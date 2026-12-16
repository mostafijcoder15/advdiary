<?php
namespace App\Repository;
use App\Interface\CaseRegistrationInterface;
use App\Models\CaseRegistration;
class CaseRegistrationRepository implements CaseRegistrationInterface
{
    public function index()
    {
        $user_id                = Auth()->user()->id;
        $caseinfos              = CaseRegistration::latest()->where('user_id',$user_id)->get();
        return $caseinfos;
    }

    public function store($request)
    {
        $user_id                    = Auth()->user()->id;
        $Data                       = new CaseRegistration();
        $Data->client_name          = $request->client_name;
        $Data->other_side           = $request->other_side;
        $Data->mobile_no            = $request->mobile_no;
        $Data->payment              = $request->payment?$request->payment:0;
        $Data->cort_name            = $request->cort_name;
        $Data->case_date            = $request->case_date;
        $Data->case_number          = $request->case_number;
        $Data->user_id              = $user_id;
        $Data->status               = "Pending";
        $Data->save();
        return $Data;
    }

    // public function edit()
    // {
    //     //
    // }

    public function update($request)
    {
        $Data                       = CaseRegistration::where('id', $request->id)->first();
        $Data->client_name          = $request->client_name;
        $Data->other_side           = $request->other_side;
        $Data->mobile_no            = $request->mobile_no;
        $Data->payment              = $request->payment?$request->payment:0;
        $Data->cort_name            = $request->cort_name;
        $Data->case_date            = $request->case_date;
        $Data->case_number          = $request->case_number;
        $Data->save();
        return $Data;
    }

    // public function delete()
    // {
    //     // $category = Category::where('id', $category->id)->delete();
    //     // return $category;
    // }

}