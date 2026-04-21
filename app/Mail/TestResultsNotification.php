<?php

namespace App\Mail;

use App\Models\Testreport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestResultsNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $testreport;

    public function __construct(Testreport $testreport)
    {
        $this->testreport = $testreport;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Test Results Are Ready - Doctor Appointment System',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.test-results',
            with: [
                'testreport' => $this->testreport,
                'appointment' => $this->testreport->appointment,
                'patientName' => $this->testreport->appointment->name,
                'testName' => $this->testreport->test,
                'testDate' => $this->testreport->test_date,
                'result' => $this->testreport->result,
                'referenceRange' => $this->testreport->ref_range,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
