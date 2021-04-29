<?php

namespace App\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

use App\Mail\TransaksiBillingEmail;
use App\Mail\TransaksiTopUpEmail;
use App\Mail\TransaksiLimitTopUpEmail;

class SendEmailServices
{
    public static function sendMailBilling($address, $mail)
    {
        try {
            $sendEmail = Mail::to($address)->send(new TransaksiBillingEmail($mail));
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

    public static function sendMailTopUp($address, $mail)
    {
        try {
            $sendEmail = Mail::to($address)->send(new TransaksiTopUpEmail($mail));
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

    public static function sendMailLimitTopUp($address, $mail)
    {
        try {
            $sendEmail = Mail::to($address)->send(new TransaksiLimitTopUpEmail($mail));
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
