<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mail;

    public function __construct($mail)
    {
        $this->mail = $mail;
    }

    public function build()
    {
        // return $this->from('RSIGM SIMRS')
        //             ->subject('Email Test dari Laravel')
        //             ->view('emails.test')
        //             ->with(['name' => $this->name]);
        return $this->from(env('MAIL_USERNAME', 'admin@rsigm.com'), env('MAIL_DISPLAYNAME', 'SIM-RSIGM'))
                    ->view('mail.test')
                    ->subject('TESTING EMAIL')
                    ->with([
                        'mail' => $this->mail
                    ]);
    }
}
