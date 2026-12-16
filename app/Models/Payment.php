<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Payment extends Model
{
    use HasFactory;

    protected $table ="payments";

    protected $fillable =[
       'id', 'user_id','package_id','invoice_no','bkash_payment_id','paid_amount','payment_type','payment_date','status'
    ];

    public function user_info(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
