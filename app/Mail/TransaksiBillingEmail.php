<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class TransaksiBillingEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $mail;

    public function __construct($mail)
    {
        $this->mail = $mail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from(env('MAIL_USERNAME', 'admin@rsigm.com'), env('MAIL_DISPLAYNAME', 'SIM-RSIGM'))
            ->view('mail.transaksiBillingEmail')
            ->subject('Info Limit TopUp')
            ->attach(
                public_path('/pdf/'.$this->mail['filename']), 
                [
                    'as' => $this->mail['filename'],
                    'mime' => 'application/pdf',
                ]
            )
            ->with(
                [
                    'mail' => $this->mail
                ]
            );
    }
}
