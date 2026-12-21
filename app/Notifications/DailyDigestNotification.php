<?php

namespace App\Notifications;

use App\Enums\EnquiryStatus;
use App\Models\Enquiry;
use App\Models\WhatsappClick;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DailyDigestNotification extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $yesterday = [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()];
        $new = Enquiry::with('service')->whereBetween('created_at', $yesterday)->latest()->get();
        $due = Enquiry::with('service')->whereNotNull('follow_up_at')->where('follow_up_at', '<=', now()->endOfDay())
            ->whereNotIn('status', [EnquiryStatus::Won, EnquiryStatus::Lost, EnquiryStatus::Spam])->orderBy('follow_up_at')->get();
        $clicks = WhatsappClick::whereBetween('created_at', $yesterday)->count();

        $list = fn ($items, $empty) => $items->isEmpty() ? '<p style="color:#7a7064;">'.$empty.'</p>' : '<ul>'.$items->map(fn ($e) => '<li><a href="'.url('/admin/enquiries/'.$e->id).'">'.e($e->reference.' · '.$e->name).'</a> · '.e($e->service?->title ?? 'General').' · '.e($e->location).($e->follow_up_at ? ' · due '.$e->follow_up_at->format('j M H:i') : '').'</li>')->implode('').'</ul>';

        $html = '<p>Good morning. Here is your ICONHOD summary for '.now()->format('l j F').'.</p>'
            .'<h2>New enquiries yesterday ('.$new->count().')</h2>'.$list($new, 'No new enquiries yesterday.')
            .'<h2>Follow-ups due today ('.$due->count().')</h2>'.$list($due, 'Nothing due today.')
            .'<p><strong>'.$clicks.'</strong> WhatsApp clicks yesterday.</p>';

        return (new MailMessage)
            ->subject('ICONHOD daily summary · '.$new->count().' new, '.$due->count().' follow-ups')
            ->view('emails.simple', ['heading' => 'Your daily summary', 'html' => $html, 'subject' => 'Daily summary'])
            ->withSymfonyMessage(fn ($m) => $m->getHeaders()->addTextHeader('X-ICONHOD-Type', 'digest'));
    }
}
