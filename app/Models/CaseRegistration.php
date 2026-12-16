<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
class CaseRegistration extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'case_registrations';

    public $primaryKey = 'id';

    public $timestamps = true;
    protected $guarded = [];

    public function next_case()
    {
        return $this->hasMany(CaseNextSchedule::class,'case_registration_id','id');
    }

    public function complainant_info()
    {
        return $this->belongsTo(User::class,'complainant','id');
    }

    public function second_complainant_info()
    {
        return $this->belongsTo(User::class,'second_complainant','id');
    }

    public function third_complainant_info()
    {
        return $this->belongsTo(User::class,'third_complainant','id');
    }

    public function four_complainant_info()
    {
        return $this->belongsTo(User::class,'four_complainant','id');
    }

    public function five_complainant_info()
    {
        return $this->belongsTo(User::class,'five_complainant','id');
    }

    public function secretary_info()
    {
        return $this->belongsTo(User::class,'secretary','id');
    }

    public function client()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }

    public function category(){
        return $this->belongsTo(CaseCategory::class,'category_id');
    }

    public function status_name(){
        return $this->belongsTo(StatusSetting::class,'status','id');
    }

    public function court(){
        return $this->belongsTo(CourtDetail::class,'court_id','id');
    }

    public function district(){
        return $this->belongsTo(District::class,'district_id','id');
    }

    public function thana(){
        return $this->belongsTo(Thana::class,'thana_id','id');
    }

}
