<?php

namespace App\Mail;

use App\Models\Prescription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PrescriptionNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $prescription;

    public function __construct(Prescription $prescription)
    {
        $this->prescription = $prescription;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Prescription Is Ready - Doctor Appointment System',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.prescription-notification',
            with: [
                'prescription' => $this->prescription,
                'appointment' => $this->prescription->appointment,
                'patientName' => $this->prescription->appointment->name,
                'doctorName' => $this->prescription->appointment->doctor->name ?? 'Doctor',
                'medicines' => $this->prescription->medicines ?? '',
                'instructions' => $this->prescription->instructions ?? '',
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
