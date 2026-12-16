<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use DB;
use Exception;

class ApiTokenManager{

  private static $instance=NULL;
    public $deviceName;
    public $deviceModel;
    public $deviceOS;
    public $platform;
    public $appVersion;
    public $deviceIP;

  protected $model, $tokenable_table='personal_access_tokens', $bearer_token;

  public function __construct($model=NULL){

    $this->model=$model;

  }

  public static function init(){

    if(is_null(self::$instance)){
      self::$instance=new self();
    }

    $req = request();

    //info($req->headers->all());


    self::$instance->deviceName  = $req->header('Device-Name');
    self::$instance->deviceModel = $req->header('Device-Model');
    self::$instance->deviceOS    = $req->header('Device-OS');
    self::$instance->platform    = $req->header('Platform');
    self::$instance->appVersion  = $req->header('App-Version');

    // Get device IP
    self::$instance->deviceIP    = $req->header('Device-IP') ?? $req->ip();

    self::$instance->bearer_token=$req->bearerToken();

    //self::$instance->bearer_token=request()->bearerToken();

    return self::$instance;

  }

  public function createToken(String $token_name, Array $token_abilities=["*"]){

    if(empty($this->model)){
      throw new Exception("Required model is missing to create token.");
    }

    $token=$this->createUniqueToken();

    DB::table($this->tokenable_table)->insert([
      'tokenable_type'=>get_class($this->model),
      'tokenable_id'=>$this->model->id,
      'name'=>$token_name,
      'token'=>$token,
      'abilities'=>json_encode($token_abilities),
      'created_at'=>now()->toDateTimeString()
    ]);

    return $token;

  }

  public function tokenCan($token_ability){

    $token=DB::table($this->tokenable_table)->where(
      'token', $this->bearer_token
    )->first();

    if(empty($token)) return FALSE;
    else{

      $token_abilities=json_decode($token->token_abilities, TRUE);

      if(in_array($token_ability, $token_abilities)) return TRUE;
      else return FALSE;

    }

  }

  public function tokens(){

    $token=DB::table($this->tokenable_table)->where(
      'token', $this->bearer_token
    )->first();

    if($token){

      DB::table($this->tokenable_table)->where(
        'token', $this->bearer_token
      )->update([
        'last_used_at'=>now()->toDateTimeString()
      ]);

      return DB::table($this->tokenable_table)->where([
        'tokenable_type'=>$token->tokenable_type,
        'tokenable_id'=>$token->tokenable_id
      ])->pluck('token');

    }else return NULL;

  }

  public function currentAccessToken(){

    info($this->tokenable_table);
    info($this->bearer_token);

    if (!$this->bearer_token) {
        return null;
    }

    $token=DB::table($this->tokenable_table)->where(
      'token', $this->bearer_token
    )->whereNotNull('token')->first();

     if (empty($token)) {
        return null;
    }

    // if(empty($token)) return NULL;
    // else{

      DB::table($this->tokenable_table)->where(
        'token', $this->bearer_token
      )->update([
        'last_used_at'=>now()->toDateTimeString()
      ]);

      return $this->bearer_token;

    // }

  }

  public function deleteTokens($name=NULL){

    $token=DB::table($this->tokenable_table)->where(
      'token', $this->bearer_token
    )->first();

    if($token){

      $delete_qb=DB::table($this->tokenable_table)->where([
        'tokenable_type'=>$token->tokenable_type,
        'tokenable_id'=>$token->tokenable_id
      ])->whereNotNull('token');

      if($name) $delete_qb->where('name', $name);

      return $delete_qb->delete();

    }elseif($this->model){

      $delete_qb=DB::table($this->tokenable_table)->where([
        'tokenable_type'=>get_class($this->model),
        'tokenable_id'=>$this->model->id
      ])->whereNotNull('token');

      if($name) $delete_qb->where('name', $name);

      return $delete_qb->delete();

    }else return FALSE;

  }

  public function deleteCurrentAccessToken(){

    return DB::table($this->tokenable_table)->where(
      'token', $this->bearer_token
    )->whereNotNull('token')->delete();

  }

  public function user(){

    $token=DB::table($this->tokenable_table)->where(
      'token', $this->bearer_token
    )->first();

    if($token){

      DB::table($this->tokenable_table)->where(
        'token', $this->bearer_token
      )->update([
        'last_used_at'=>now()->toDateTimeString()
      ]);

      $model=(String) $token->tokenable_type;
      return $model::find($token->tokenable_id);

    }else return NULL;

  }

  protected function createUniqueToken(){

    do{

      $token=Str::random(64);
      $token_exists=DB::table($this->tokenable_table)->where(
        'token', $token
      )->exists();

    }while($token_exists);

    return $token;

  }

}
