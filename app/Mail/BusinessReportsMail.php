<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BusinessReportsMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject;
    public $salesReportPath;
    public $purchaseReportPath;

    /**
     * Create a new message instance.
     */
    public function __construct($subject, $salesReportPath, $purchaseReportPath)
    {
        //
        $this->subject = $subject;
        $this->salesReportPath = $salesReportPath;
        $this->purchaseReportPath = $purchaseReportPath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->subject
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        return new Content(
            view: 'emails.business_reports',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            $this->salesReportPath, ['as' => 'Sales_Report.pdf'],
            $this->purchaseReportPath, ['as' => 'Purchase_Report.pdf'],
        ];
    }
}
