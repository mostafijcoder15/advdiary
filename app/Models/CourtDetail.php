<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourtDetail extends Model
{
    use HasFactory;

    protected $table = 'court_details';

    protected $fillable =['user_id','court_name','location','status'];

    public function user(){
        return $this->belongsTo('App\Models\User','user_id');
    }
}
