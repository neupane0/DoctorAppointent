<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentBooked extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $appointment;

    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Appointment Booking Confirmation - Doctor Appointment System',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.appointment-booked',
            with: [
                'appointment' => $this->appointment,
                'patientName' => $this->appointment->name,
                'doctorName' => $this->appointment->doctor->name ?? 'Doctor',
                'departmentName' => $this->appointment->department->name ?? 'Department',
                'appointmentDate' => $this->appointment->scheduled_date,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
