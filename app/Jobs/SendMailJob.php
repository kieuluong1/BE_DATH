<?php

namespace App\Jobs;

use App\Mail\SendOTPMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendMailJob implements ShouldQueue
{
    use Queueable;

    public $mail_nguoi_nhan;
    public $ma_otp;

    public function __construct($mail_nguoi_nhan, $ma_otp)
    {
        $this->mail_nguoi_nhan  = $mail_nguoi_nhan;
        $this->ma_otp           = $ma_otp;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->mail_nguoi_nhan)->send(new SendOTPMail($this->ma_otp));
    }
}
