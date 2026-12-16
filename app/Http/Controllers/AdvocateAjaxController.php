<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\CaseRegistration;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AdvocateAjaxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

       if(request()->ajax()) {

            if(!empty($request->from_date)) {

                $data = User::latest()->where('user_type',1)
                    ->whereBetween('reg_date', array($request->from_date, $request->to_date))
                    ->get();

            } else {

                $data = User::latest()->where('user_type',1)->get();

            }

            // $alldata =  datatables()->of($data)->make(true);
            $alldata =  DataTables::of($data)->addIndexColumn()
            ->addColumn('action', function ($row) {

                $btn = '<a href="'. route('advocate.edit', $row->id) .'" class="btn btn-info btn-sm" title="Edit User"> <i class="fa fa-edit"></i> </a> &nbsp';
                $btn .= '<a href="'.route('advocate.delete',$row->id).'" class="btn btn-danger btn-sm" id="userdelete" title="Delete User"> <i class="fa fa-trash"></i> </a> &nbsp';

                $btn .= ' <a href="'.route('advocate.details',$row->id).'" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                </a>';
                return $btn;
            })->rawColumns(['action'])->make(true);
            return $alldata;
        }

        return view('admin.advocate.index');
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


    public function clientReport(Request $request)
    {
        // return $request->complainant;
        $user_ref_id = Auth()->user()->id;
        if(request()->ajax()) {

             if(!empty($request->client_id)) {
                    $keyword = $request->client_id;
                 $data = CaseRegistration::latest()->where('user_id',$request->client_id)
                     ->get();

             } else {

                 $data = null;

             }

             // $alldata =  datatables()->of($data)->make(true);
             $alldata =  DataTables::of($data)->addIndexColumn()
             ->addColumn('action', function ($row) {

                 $btn = '<a href="'. route('clientreportpdf.download', $row->id) .'" id="pdfdownload" class="btn btn-info btn-sm pdfdownload" title="PDF"> <i class="fa fa-download"></i> </a> &nbsp';
                //  $btn .= '<a href="'. route('clientreportexcel.download', $row->id) .'" id="exceldownload" class="btn btn-success btn-sm exceldownload" title="Excel"> <i class="fa fa-download"></i> </a> &nbsp';

                 return $btn;
             })->rawColumns(['action'])->make(true);
             return $alldata;
         }

         return view('admin.clientreport.index');
    }
}
