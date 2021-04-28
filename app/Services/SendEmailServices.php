<?php

namespace App\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use App\Mail\TestingEmail;

class SendEmailServices
{
    public static function sendMail($address, $mail)
    {
        try {
            $sendEmail = Mail::to($address)->send(new TestingEmail($mail));
            $result = array(
                'status' => TRUE,
                'message' => 'Send email success.'
            );
            return $result;
        } catch (Exception $e) {
            $result = array(
                'status' => FALSE,
                'message' => $e->getMessage()
            );
            return $result;
        }
    }
}
