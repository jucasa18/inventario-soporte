<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketCreatedConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public Ticket $ticket;

    public function __construct(Ticket $ticket)
    {
        $this->ticket = $ticket;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmación de registro de ticket: '
                . $this->ticket->ticket_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.tickets.created-confirmation',
            with: [
                'ticket' => $this->ticket,
                'url' => route('tickets.show', $this->ticket),
            ],
        );
    }

    public function attachments(): array
    {
        $this->ticket->loadMissing([
            'employee.department',
            'category',
            'equipment',
        ]);

        $pdf = Pdf::loadView('tickets.pdf.ticket', [
            'ticket' => $this->ticket,
        ])->output();

        return [
            Attachment::fromData(
                fn () => $pdf,
                'Ticket-' . $this->ticket->ticket_number . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}