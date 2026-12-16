<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserWisePackage extends Model
{
    use HasFactory;

    protected $fillable =['id','user_id','package_id','package_status'];

    public function user_package_name(){
        return $this->belongsTo(Package::class,'package_id', 'id');
    }
}
