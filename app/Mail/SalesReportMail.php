<?php

namespace App\Mail;

namespace App\Mail;

use App\Business;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SalesReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $business;
    public $pdfPath;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Business $business, $pdfPath)
    {
        $this->business = $business;
        $this->pdfPath = $pdfPath;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('email.business_reports')
            ->subject('Your Sales Report')
            ->attach($this->pdfPath)
            ->with([
                'businessName' => $this->business->name,
            ]);
    }
}
