<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CaseNextSchedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'case_next_schedules';

    public $primaryKey = 'id';

    public $timestamps = true;
    protected $guarded = [];

    public function status_name(){
        return $this->belongsTo(StatusSetting::class,'status','id');
    }

    public function  caseDocument(){
        return $this->belongsTo(Media::class,'document_id','id');
    }
    public function fixed_step(){
        return $this->belongsTo(FixedForStep::class,'fixed_for_id','id');
    }
}
