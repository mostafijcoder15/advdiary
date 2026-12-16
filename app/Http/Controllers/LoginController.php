<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\LoginLog;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            // return route('admin/dashborad');
            return redirect()->intended('/dashboard');
        }
        return view('auth/admin_login');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     *
     * Store a newly created resource in storage.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store_old(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            // dd(Auth()->user()->name);
            $user = Auth()->user();

            $request->session()->regenerate(); // VERY IMPORTANT

            $name = $user->name;

            $user->remember_token = $request->_token; // This is the CSRF token from the form
            $user->last_logged_at = now();
            $user->update();


            if(Auth()->user()->status == 1){
                if($user->user_type == 1){
                    login_log($user->id, 'web');
                }
                $request->session()->regenerate();
                return redirect()->intended('/dashboard')->with('success', 'Your are successfully logedin');

            }else{
                Auth::logout();
                return back()->with('info', 'Welcome '. $name .'. '. 'For accessing this site you need to approval of admin. Please Contact with admin');

                // withErrors([
                //     'email' => 'Welcome '. $name .'. '. 'For accessing this site you need to approval of admin. Please Contact with admin',
                // ])->onlyInput('email');
            }

        }
        return back()->withErrors([
            'email' => 'Your email & password does not match.',
        ])->onlyInput('email');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate(); // VERY IMPORTANT

            $user = Auth::user();

            if ($user->status != 1) {
                Auth::logout();
                return back()->with(
                    'info',
                    'Welcome ' . $user->name . '. Admin approval required.'
                );
            }

            // 👉 Get session ID (this is your WEB token)
            $sessionId = $request->session()->getId();

            // Save login log
            login_log($user->id, 'web', $sessionId);

            $user->last_logged_at = now();
            $user->save();

            return redirect()->intended('/dashboard')
                ->with('success', 'You are successfully logged in');
        }

        return back()->withErrors([
            'email' => 'Your email & password does not match.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {

            $sessionId = $request->session()->getId();

            LoginLog::where('user_id', $user->id)
                ->where('session_id', $sessionId)
                ->whereNull('logout_at')
                ->update([
                    'logout_at' => now(),
                ]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.show')
            ->with('success', 'You are successfully logged out');
    }





    public function logout_old(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            // Clear the remember token
            $user->remember_token = null;
            $user->save();
        }

        Auth::logout();

        return redirect()->route('login.show')->with('success', 'your are successfully logout');
        // return redirect()->route('login.index');
    }
}
