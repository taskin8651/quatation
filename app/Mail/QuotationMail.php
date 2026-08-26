<?php

namespace App\Mail;

use App\Models\Quotation;
use App\Services\CompanyMailer;
use App\Services\PdfService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuotationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly Quotation $quotation,
        public readonly string $customMessage,
    ) {
    }

    public function envelope(): Envelope
    {
        $smtp = CompanyMailer::resolveSettings($this->quotation->company);

        return new Envelope(
            from: new Address(
                ($smtp['from_address'] ?? null) ?: ($this->quotation->company->email ?: config('mail.from.address')),
                ($smtp['from_name'] ?? null) ?: $this->quotation->company->name
            ),
            subject: "Quotation {$this->quotation->quotation_number} from {$this->quotation->company->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.quotation',
            with: [
                'quotation' => $this->quotation,
                'customMessage' => $this->customMessage,
                'publicUrl' => route('public.quotations.show', $this->quotation->secure_token),
            ],
        );
    }

    public function attachments(): array
    {
        $pdf = app(PdfService::class)->quotation($this->quotation);

        return [
            \Illuminate\Mail\Mailables\Attachment::fromData(fn () => $pdf->output(), $this->quotation->quotation_number.'.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
