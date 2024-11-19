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
        $email = $this->view('email.proformainvoice') // Use a Blade or HTML view
            ->with([
                'sales' => $this->data['sales'],
                'business' => $this->data['business'],
            ]) // Pass necessary variables
            ->subject('Proforma Invoice');

        // Embed the business logo if it exists
        if (!empty($this->data['business']->image_logo)) {
            $logoPath = storage_path('app/files/' . $this->data['business']->image_logo);

            if (file_exists($logoPath)) {
                $email->withSwiftMessage(function ($message) use ($logoPath) {
                    $imageCid = $message->embed(\Swift_Image::fromPath($logoPath)); // Embed image with SwiftMailer
                    $this->data['logoCid'] = $imageCid; // Store the CID to pass it to the view
                });
            }
        }

        return $email;
    }
}
