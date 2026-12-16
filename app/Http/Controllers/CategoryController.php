<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ClientCategory;
use App\Models\CaseCategory;
use App\Models\StatusSetting;
use Auth;

class CategoryController extends Controller
{
    public function clientCategory(){

        $data['client_categories'] =ClientCategory::orderBy(
            'client_category','ASC'
        )->get();

        return view('admin.client_category.list',$data);
    }

    public function caseCategory(){

        $case_categories =CaseCategory::orderBy(
            'case_category','ASC'
        )->paginate(50);

        $page_sl=new \App\Helpers\PageSL($case_categories);

        $data =[
            'case_categories' => $case_categories,
            'page_sl' => $page_sl
        ];

        return view('admin.case_category.list',$data);
    }

    public function advCustomCaseCategory(){

        $user_id = Auth::user()->id;

        $data['case_categories'] =CaseCategory::where(
            'user_id',$user_id
        )->orderBy(
            'case_category','ASC'
        )->get();

        return view('admin.case_category.custom_list',$data);
    }

    public function statusSetting(){

        $data['status_setting'] =StatusSetting::orderBy(
            'name','ASC'
        )->get();

        return view('admin.status_setting.list',$data);
    }
}
