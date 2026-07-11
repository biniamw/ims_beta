<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProformaMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $message,$subject,$filename;
    public function __construct($message,$subject,$filename)
    {
        
        $this->message=$message;
        $this->subject=$subject;
        $this->filename=$filename;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->markdown('emails.proformaemails')->attach(public_path('/storage/proformas/'.$this->filename));
    }
}