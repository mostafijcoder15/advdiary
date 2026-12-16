<?php

namespace App\Http\Middleware;

use Closure;

class CheckCronJobToken
{
    public function handle($request, Closure $next)
    {
        $cron_job_token =$request->header('Case-Next-Date-Token');

        if($cron_job_token=='V6YIYqjvMUMCu4jweuofkkesEhqCF6FFjmVARz6dFvuGcQpyUOZzk30mWPABi7AiVtDTYBMBJZh'){
            return $next($request);
        }else{
            abort(404);
        }

    }
}
