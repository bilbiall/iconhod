<?php

namespace App\Notifications;

use App\Models\Enquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewEnquiryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Enquiry $enquiry) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $e = $this->enquiry->loadMissing('service');

        return (new MailMessage)
            ->subject('New enquiry '.$e->reference.': '.$e->name.' ('.($e->service?->title ?? 'General').')')
            ->view('emails.enquiry', ['enquiry' => $e, 'adminUrl' => url('/admin/enquiries/'.$e->id)])
            ->withSymfonyMessage(function ($message) use ($e) {
                $message->getHeaders()->addTextHeader('X-ICONHOD-Type', 'enquiry');
                $message->getHeaders()->addTextHeader('X-ICONHOD-Enquiry', (string) $e->id);
                if ($e->email) {
                    $message->replyTo($e->email);
                }
            });
    }
}
