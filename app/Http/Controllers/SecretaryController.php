<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class SecretaryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_ref_id = Auth()->user()->id;
        $secretarys = User::latest()->where('ref_id',$user_ref_id)->where('user_type',5)->get();
        return view('admin.secretary.index', ['secretarys' => $secretarys]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.secretary.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
        ],[
            'name.required' => 'Name field is required.',
            'name.min' => 'Name field is minimun 3 characters.',
            'email.required' => 'Email field is required.',
            'email.unique' => 'This Email field is already exist.',
            'phone.required' => 'Phone field is required.',
        ]);
        if($validate->fails()){
        return back()->withErrors($validate->errors())->withInput();
        }
        
        $user_info = Auth()->user();  // user type 5 = secretary ,user type 1 = advocate , user type 2 = admin, user type 3=mamlakari, user type 4 = admin refarence user
      
        $user            = new User();
        $user->ref_id    = $user_info->id;
        $user->name      = $request->name;
        $user->email     = $request->email;
        $user->phone     = $request->phone;
        $user->address   = $request->address;
        $user->user_type = 5;
        $user->status    = 1;
        $user->save();
        $notification   = ['message' => 'Secretary has been created successfully', 'alert-type' => 'success'];
        return Redirect()->route('secretary.index')->with($notification);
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
        $secretaryinfo            = User::findOrFail($id);
        return view('admin.secretary.edit',compact('secretaryinfo'));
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
        $user = User::where('id', $request->id)->first();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->phone    = $request->phone;
        $user->address  = $request->address;
        $user->status   = $request->status;
        $user->save();
        $notification   = ['message' => 'Sectetary has been updated successfully', 'alert-type' => 'success'];
        return Redirect()->route('secretary.index')->with($notification);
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

    public function secretaryDelete($id)
    {
        User::find($id)->delete();
        return redirect()->route('secretary.index');
    }

    public function details($id)
    {
        $secretary = User::where('id',$id)->first();
        
        return view('admin.secretary.detail',compact('secretary'));
    }
}
