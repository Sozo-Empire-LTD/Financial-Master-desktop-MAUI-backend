<?php

namespace App\Mail;

use App\Business;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalesReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $business;
    public $pdfPaths;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Business $business, array $pdfPaths)
    {
        $this->business = $business;
        $this->pdfPaths = $pdfPaths;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $email = $this->view('email.business_reports')
            ->subject('Financial Master Business Report For ' . $this->business->name . ':')
            ->with([
                'businessName' => $this->business->name,
            ]);

        // Attach all PDFs
        foreach ($this->pdfPaths as $pdfPath) {
            $email->attach($pdfPath);
        }

        return $email;
    }
}
