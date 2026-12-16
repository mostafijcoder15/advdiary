<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ChangePasswordController extends Controller
{
    public function index()
    {
        return view('password.changepassword');
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'password' => 'required|confirmed|min:6'
        ]);

        $user = Auth::user();

        if (!empty($user)) {
            $new_password = Hash::make($request->password);
            if (User::where('id', $user->id)->update(['password' => $new_password])) {
                
                Auth::logout();
                return redirect()->route('login.show')->with('success', 'your are successfully change password');
            } else {
                return 'Password not change';
            }

        } else {
            return 'The password confirmation does not match';
        }
    }


    public function forgetPassword()
    {
        return view('password.forgetpassword');
        
    }

    public function forgetPasswordSendLink(Request $request)
    {
        // Normalize before validation so "  USER@Mail.com  " still passes.
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $request->validate([
            'email' => 'required|email|max:255',
        ]);

        $email = $request->input('email');

        $user_info = User::whereRaw('LOWER(email) = ?', [$email])->select('id', 'email', 'name')->first();

        if ($user_info) {
            $reset_code = self::generateResetPasswordCode();

            User::where('id', $user_info->id)->update(['pass_reset_code' => $reset_code]);

            // Build URL from the current request host so the link works on
            // both local (advdiary.test) and production domains, regardless
            // of APP_URL misconfiguration. Pure email system, no SMS.
            $url = $request->getSchemeAndHttpHost() . "/reset-password/" . $reset_code;
            $name = $user_info->name;
            $user = [
                'name' => $name,
                'email' => $user_info->email,
                'url' => $url
            ];

            try {
                Mail::to($user_info->email)->send(new \App\Mail\ResetPasswordMail($user));
            } catch (\Throwable $e) {
                Log::error('Forgot password mail failed for ' . $user_info->email . ': ' . $e->getMessage());

                return back()->withInput()->with('info', 'We could not send the reset email right now. Please try again later or contact support.');
            }

            return back()->with('success', 'Please check your email. We have sent a password reset link to ( ' . e($user_info->email) . ' )');

        } else {
            return back()->withInput()->with('info', 'This email is not registered. Please check the email or contact admin.');

        }

    }

    public static function generateResetPasswordCode()
    {
        // Secure random token (old 6-digit codes still validate on reset).
        $reset_code = Str::random(64);
        if (User::where('pass_reset_code', $reset_code)->exists()) {
            return self::generateResetPasswordCode();
        }
        return $reset_code;
    }

    public function resetPasswordView($reset_code)
    {
        $exists = User::where('pass_reset_code', $reset_code)->exists();
        if (!$exists) {
            return redirect()->route('forget.password')->with('info', 'This reset link is invalid or expired. Please request a new one.');
        }
        return view('password.resetpassword',compact('reset_code'));
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'reset_code' => 'required|string',
            'password' => 'required|confirmed|min:6',
            'password_confirmation' => 'required',
        ]);

        $user_info = User::where('pass_reset_code', $request->reset_code)->select('id', 'email')->first();

        if ($user_info) {
            $new_password = Hash::make($request->password);
            User::where('id', $user_info->id)->update(['password' => $new_password, 'pass_reset_code' => null]);
           
            return redirect()->route('login.show')->with('success', 'You have successfully reset your password. Please login.');

        } else {

            return back()->with('info', 'Your link is invalid or expired. Please try forgot password again.');

        }
        
    }
}
