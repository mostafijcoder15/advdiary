<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\SupportToken;
use App\Models\SupportTokenComment;
use Illuminate\Support\Facades\Auth;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }



    public function boot()
    {
        View::composer('*', function ($view) {


            if (Auth::check()) {
                $client_token_comment_count = 0;
                $admin_token_comment_count = 0;
                $user = Auth::user();

                $support_token_id = SupportToken::where('user_id', $user->id)
                ->pluck('id')
                ->toArray();

                $client_token_comment_count = SupportTokenComment::whereIn('token_id', $support_token_id)
                    ->whereNull('admin_read_at')
                    ->where('type','admin')
                    ->count();
                   // dd($client_token_comment_count);

                $admin_token_comment_count = SupportTokenComment::whereNull('client_read_at')
                    ->where('type','client')
                    ->count();
                    //dd($admin_token_comment_count);

                    $view->with('client_token_comment_count', $client_token_comment_count);
                    $view->with('admin_token_comment_count', $admin_token_comment_count);
            }


        });
    }

}
