<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendOTPMail extends Mailable
{
    use Queueable, SerializesModels;

    public $ma_otp;

    public function __construct($ma_otp)
    {
        $this->ma_otp = $ma_otp;
    }

    public function build()
    {
        $this->subject("Mã OTP Xác Thực Đăng Nhập")->view('send_otp', ['ma_otp' => $this->ma_otp]);
    }


}
