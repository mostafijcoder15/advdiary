<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MobileForgotPasswordOtp extends Mailable
{
    use Queueable, SerializesModels;

    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function envelope()
    {
        return new Envelope(
            from: new Address(
                config('mail.from.address'),
                config('mail.from.name')
            ),
            subject: "Your Password Reset Code - Advocate's Diary",
        );
    }

    public function content()
    {
        view()->share('data', $this->data);

        return new Content(
            view: 'emails.mobile_forgot_password_otp',
        );
    }

    public function attachments()
    {
        return [];
    }
}
