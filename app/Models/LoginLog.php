<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    use HasFactory;

    protected $table = 'login_logs';

    public $timestamps = false;

    protected $fillable =['id','user_id','device_check','login_at','logout_at','session_id'];

    public function added_by(){
        return $this->belongsTo(User::class,'user_id');
    }
}
