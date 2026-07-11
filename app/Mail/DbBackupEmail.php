<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DbBackupEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public $message,$subject,$dbname;
    public function __construct($message,$subject,$dbname)
    {
        
        $this->message=$message;
        $this->subject=$subject;
        $this->dbnames=$dbname;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
         return $this->markdown('email.dbbackup')->attach(public_path('/db_backup/'.$this->dbnames));
        //return $this->view('view.name');
    }
}
