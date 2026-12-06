<?php

namespace App\Mail;

use App\Models\Student;
use App\Models\StudentCardActionNotice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudentCardActionRequiredMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Student $student,
        public StudentCardActionNotice $notice
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Action required before your student card can be issued',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.student-card-action-required',
        );
    }
}
