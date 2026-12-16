<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SecretaryAjaxController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_ref_id = Auth()->user()->id;
       if(request()->ajax()) {

            if(!empty($request->from_date)) {

                $data = User::latest()->where('ref_id',$user_ref_id)
                    ->where('user_type',5)
                    ->whereBetween('reg_date', array($request->from_date, $request->to_date))
                    ->get();

            } else {

                $data = User::latest()->where('ref_id',$user_ref_id)->where('user_type',5)->get();

            }

            // $alldata =  datatables()->of($data)->make(true);
            $alldata =  DataTables::of($data)->addIndexColumn()
            ->addColumn('action', function ($row) {
                   
                $btn = '<a href="'. route('secretary.edit', $row->id) .'" class="btn btn-info btn-sm" title="Edit User"> <i class="fa fa-edit"></i> </a> &nbsp';
                $btn .= '<a href="'.route('secretary.delete',$row->id).'" class="btn btn-danger btn-sm" id="secretarydelete" title="Delete User"> <i class="fa fa-trash"></i> </a> &nbsp';
               
                $btn .= ' <a href="'.route('secretary.details',$row->id).'" class="btn btn-primary btn-sm"  title="Details"> <i class="fa fa-info-circle" aria-hidden="true"></i>
                </a>';
                return $btn;
            })->rawColumns(['action'])->make(true);
            return $alldata;
        }

        return view('admin.secretary.index');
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
}
