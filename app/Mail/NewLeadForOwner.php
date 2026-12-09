<?php

namespace App\Mail;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewLeadForOwner extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [60, 300, 900, 3600];

    public function __construct(public Lead $lead) {}

    public function envelope(): Envelope
    {
        $service = $this->lead->service?->title ?? 'General inquiry';

        return new Envelope(subject: "New inquiry {$this->lead->reference_no}: {$service}, {$this->lead->zip}");
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.new-lead-owner');
    }
}
