<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProformaEmail extends Mailable
{
    use Queueable, SerializesModels;

    private $data;

    /**
     * Create a new message instance.
     *
     * @param array $data
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.proformainvoice')
            ->subject('Proforma Invoice for ' . $this->data['sales']->client_email)
            ->with([
                'sales' => $this->data['sales'],
                'business' => $this->data['business'],
            ]);
    }
}
