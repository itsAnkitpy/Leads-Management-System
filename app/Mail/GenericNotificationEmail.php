<?php

namespace App\Mail;

use App\Models\Client; // <-- Import the Client model
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class GenericNotificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    public $body;
    public $client; // <-- Make client public

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($subject, $body, Client $client)
    {
        $this->subject = $subject;
        $this->body = $body;
        $this->client = $client; // <-- Assign client
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject($this->subject)
                    ->markdown('emails.generic');
    }
}
