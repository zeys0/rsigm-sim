<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Auth;

class TransaksiTopUpEmail extends Mailable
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
                        ->view('mail.transaksiTopUpEmail')
                        ->subject('Info TopUp')
                        ->with([
                            'mail' => $this->mail
                        ]);
    }
}
