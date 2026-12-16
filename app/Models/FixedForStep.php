<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FixedForStep extends Model
{
    use HasFactory;

    protected  $table = 'fixed_for_steps';

    protected $fillable =[
        'id',
        'user_id',
        'fixed_for',
        'status', 
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function fixedForUsed(){
        return $this->hasMany(CaseNextSchedule::class,'fixed_for_id');
    }
}
