<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;


class PackageController extends Controller
{
     
    public function clientPackage()
    {
        $data['packages'] = Package::where('status',1)
                ->orderBy('case_limit','asc')
                ->get();
        return view('admin.package.list',$data);
    }
 
     
   

    
   
    public function destroy($id)
    {
        //
    }
}
