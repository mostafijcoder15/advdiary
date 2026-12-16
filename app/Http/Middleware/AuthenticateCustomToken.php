<?php

namespace App\Http\Middleware;

use Closure;

use App\Helpers\ApiTokenManager;

class AuthenticateCustomToken{

    public function handle($request, Closure $next){

        $atm=ApiTokenManager::init();

        $token=$atm->currentAccessToken();

        if($token){
            return $next($request);
        }else{
            return response(['msg'=>'Unauthorised request'], 401);
        }

    }

}
