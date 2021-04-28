<?php

namespace App\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use App\Mail\TestingEmail;

class SendEmailServices
{
    public static function sendMail($address, $mail)
    {
        Mail::to($address)->send(new TestingEmail($mail));
    }
}
