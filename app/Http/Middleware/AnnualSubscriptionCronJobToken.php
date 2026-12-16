<?php

namespace App\Http\Middleware;

use Closure;

class AnnualSubscriptionCronJobToken
{
    public function handle($request, Closure $next)
    {
        $token =$request->header('Annual-Subscription-Token');

        if($token=='V6YIYqjvMUMCu4jweuofkkesEhqCF6FFjmVARz6dFvuGcQpyUOZzk30mWPABi7AiVtDTYBMBJZhMosTafIjuAda'){
            return $next($request);
        }else{
            abort(404);
        }

    }
}
