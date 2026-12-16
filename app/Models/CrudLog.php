<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrudLog extends Model
{
    use HasFactory;

    protected $table = 'crud_logs';

    public $timestamps = false;

    protected $fillable =['id','user_id','case_id','description','device_check','sent_at','device_name','device_platform','device_ip'];

    public function added_by(){
        return $this->belongsTo(User::class,'user_id');
    }

    public function caseDetails(){
        return $this->belongsTo(CaseRegistration::class,'case_id');
    }
}
