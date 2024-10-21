<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProformaEmail extends Mailable
{
    use Queueable, SerializesModels;

    private $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        return $this->markdown('email.proformainvoice') // Change this to your actual view path
            ->with('sales', $this->data['sales']) // Make sure to pass the sales variable
            ->subject('Proforma Invoice')
            ->to($this->data['email']);
    }
}
