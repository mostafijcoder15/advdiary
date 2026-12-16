<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class HomeController extends Controller
{ 

    public function privacy_policy(){
        return view('privacy_policy');
    }

    public function delete_account(){
        return view('delete_account');
    }

    public function delete_user_data(){

        return view('auth.delete_user'); 
        
    }
}
