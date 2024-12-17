<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProformaEmail extends Mailable
{
    use Queueable, SerializesModels;

    private $data;
    private $pdfContent;

    /**
     * Create a new message instance.
     *
     * @param array $data
     * @param string $pdfContent
     */
    public function __construct(array $data, string $pdfContent)
    {
        $this->data = $data;
        $this->pdfContent = $pdfContent;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->view('email.proformainvoice')
            ->subject('Proforma Invoice for ' . $this->data['sales']->client_email)
            ->with([
                'sales' => $this->data['sales'],
                'business' => $this->data['business'],
            ]);

        // Attach the raw PDF content
        $email->attachData($this->pdfContent, 'Proforma_Invoice_' . $this->data['sales']->slug . '.pdf', [
            'mime' => 'application/pdf',
        ]);

        return $email;
    }
}
