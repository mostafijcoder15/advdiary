<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class UserAjaxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user_ref_id = Auth()->user()->id;
        $user_type = Auth()->user()->user_type;
        
       if(request()->ajax()) {

            if(!empty($request->from_date)) {
               
                
                if($user_type == 2){
                    $data = User::latest()->where('ref_id',$user_ref_id)
                    ->where('user_type',4)
                    ->whereBetween('reg_date', array($request->from_date, $request->to_date))
                    ->get();
                }
                if($user_type == 4){
                    $data = User::latest()->where('ref_user',$user_ref_id)
                    ->where('user_type',1)
                    ->whereBetween('reg_date', array($request->from_date, $request->to_date))
                    ->get();
        
                }

                

            } else {
                if($user_type == 2){
                    $data = User::latest()->where('ref_id',$user_ref_id)->where('user_type',4)->get();

                }
                if($user_type == 4){
                    $data = User::latest()->where('ref_user',$user_ref_id)->where('user_type',1)->get();

                }


                
            }

            // $alldata =  datatables()->of($data)->make(true);
            if($user_type == 2){
                $alldata =  DataTables::of($data)->addIndexColumn()
                ->addColumn('action', function ($row) {
                       
                    $btn = '<a href="'. route('user.edit', $row->id) .'" class="btn btn-info btn-sm" title="Edit User"> <i class="fa fa-edit"></i> </a> &nbsp';
                    $btn .= '<a href="'.route('user.delete',$row->id).'" class="btn btn-danger btn-sm" id="userdelete" title="Delete User"> <i class="fa fa-trash"></i> </a> &nbsp';
                   
                    $btn .= ' <a href="'.route('user.details',$row->id).'" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                    </a>';
                    return $btn;
                })->rawColumns(['action'])->make(true);
            }
            if($user_type == 4){
                $alldata =  DataTables::of($data)->addIndexColumn()
                ->addColumn('action', function ($row) {
                       
                  
                   
                    $btn = ' <a href="'.route('user.details',$row->id).'" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                    </a>';
                    return $btn;
                })->rawColumns(['action'])->make(true);
            }
           
            return $alldata;
        }

        return view('admin.user.index');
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
        //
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

    public function userDelete($id)
    {
        User::find($id)->delete();
        return redirect()->route('user.index');
    }

    public function details($id)
    {
        $datas = User::where('id',$id)->get();
        
        return view('admin.user.detail',compact('datas'));
    }


    public function referenceUserReport(Request $request)
    {
        // return $request->complainant;
        // $user_ref_id = Auth()->user()->id;
        if(request()->ajax()) {
             if(!empty($request->ref_user)) {
                 $data = User::latest()->where('ref_user',$request->ref_user)
                     ->get();
 
             } else {
 
                 $data = null;
 
             }
 
             // $alldata =  datatables()->of($data)->make(true);
             $alldata =  DataTables::of($data)->addIndexColumn()
             ->addColumn('action', function ($row) {
                
                //  $btn = '<a href="'. route('cortreportpdf.download', $row->id) .'" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" title="PDF"> <i class="fa fa-download"></i> </a> &nbsp';
                //  return $btn;

             })->rawColumns(['action'])->make(true);
             return $alldata;
         }
 
         return view('admin.report.referenceuserport.index');
    }
}
