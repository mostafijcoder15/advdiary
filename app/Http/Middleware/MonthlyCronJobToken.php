<?php

namespace App\Http\Middleware;

use Closure;

class MonthlyCronJobToken
{
    public function handle($request, Closure $next)
    {
        $token =$request->header('Monthly-Payment-Token');

        if($token=='V6YIYqjvMUMCu4jweuofkkesEhqCF6FFjmVARz6dFvuGcQpyUOZzk30mWPABi7AiVtDTYBMBJZhMosTafIjuAdb'){
            return $next($request);
        }else{
            abort(404);
        }

    }
}
