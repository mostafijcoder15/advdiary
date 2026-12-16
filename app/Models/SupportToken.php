<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportToken extends Model
{
    use HasFactory;

    protected $table = 'support_tokens';

    protected $fillable =['id','user_id','token_no','token','attatchment_id'];

     public function added_by(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments(){
        return $this->hasMany(SupportTokenComment::class, 'token_id');
    }
}
