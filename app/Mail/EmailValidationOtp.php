<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\User;

class EmailValidationOtp extends Mailable
{
    use Queueable, SerializesModels;
    public $email, $otp, $info;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($email, $otp)
    {  
        $this->email=$email;
        $this->otp=$otp; 
        $user = User::where('email',$email)->first();
        $this->info['user_name']=$user->name;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view(
            'emails.email_validation_otp'
        )->subject("Email Validation OTP");
    }
}
