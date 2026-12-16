<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class User extends Authenticatable
{
     use HasApiTokens, HasFactory, Notifiable, HasRoles;
     //use  Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'name',
        'house_name',
        'email',
        'password',
        'status',
        'ref_id',
        'phone',
        'licence_no',
        'user_type',
        'ref_user',
        'reg_date',
        'user_image',
        'district_id',
        'address',
        'is_package',
        'current_user_pkg_id',
        'is_payment',
        'current_payment_id',
        'media_img_id',
        'new_subscriber_status',
        'monthly_payment_status',
        'last_monthly_payment_date',
        'yearly_payment_date',
        'yearly_payment_date',
        'device_check',
        'last_logged_at',
        'user_role_type',
        'banner_status',
        'new_subscription_date',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function category(){
        return $this->belongsTo(ClientCategory::class,'category_id','id');
    }

    public function user_current_package(){
        return $this->belongsTo(Package::class,'current_user_pkg_id');
    }

    public function district(){
        return $this->belongsTo(District::class,'district_id');
    }

    public function user_feedback(){
        return $this->hasMany(UserFeedback::class,'user_id','id');
    }

    public function total_case_count(){
        return $this->hasMany(CaseRegistration::class,'user_id','id');
    }

    public function role(){
        return $this->belongsTo(Role::class,'user_role_type','id');
    }

    public function activeDevices()
    {
        return $this->hasMany(LoginLog::class, 'user_id')
            ->whereNull('logout_at');
    }

}
