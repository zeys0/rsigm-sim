<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Auth;

class TransaksiLimitTopUpEmail extends Mailable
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
        return $this->from('keuangan.rsigm@unissula.ac.id')
                        ->view('mail.transaksiLimitTopUpEmail')
                        ->subject('Info Limit TopUp')
                        ->with([
                             'mail' => $this->mail
                            ]);
    }
}
