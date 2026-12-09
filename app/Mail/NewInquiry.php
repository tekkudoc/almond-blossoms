<?php

namespace App\Mail;

use App\Models\Inquiry;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;

class NewInquiry extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Inquiry $inquiry)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $name = trim($this->inquiry->first_name.' '.$this->inquiry->last_name);

        return new Envelope(
            replyTo: [new Address($this->inquiry->email, $name)],
            subject: 'New inquiry from '.$name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $inquiry = $this->inquiry;

        return new Content(
            markdown: 'mail.new-inquiry',
            with: [
                'name' => trim($inquiry->first_name.' '.$inquiry->last_name),
                'summary' => [
                    'Event' => $inquiry->eventTypeLabel() ?: 'Not specified',
                    'Date' => $this->formatEventDate($inquiry->event_date),
                    'Guests' => $inquiry->guest_numbers ?: 'Not specified',
                ],
                'details' => [
                    'Email' => ['text' => $inquiry->email, 'href' => 'mailto:'.$inquiry->email],
                    'Phone' => ['text' => $inquiry->phone, 'href' => 'tel:'.preg_replace('/[^\d+]/', '', $inquiry->phone)],
                    'Location' => $inquiry->event_location,
                    'Budget' => $inquiry->approximate_budget,
                    'Found us via' => $inquiry->found_us_via,
                ],
            ],
        );
    }

    /**
     * Format the event date for display, leaving free text as entered.
     */
    protected function formatEventDate(?string $date): string
    {
        if (blank($date)) {
            return 'To be confirmed';
        }

        try {
            return Carbon::parse($date)->format('j M Y');
        } catch (InvalidFormatException) {
            return $date;
        }
    }
}
