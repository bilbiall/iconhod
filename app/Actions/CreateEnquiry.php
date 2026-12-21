<?php

namespace App\Actions;

use App\Models\Enquiry;
use App\Models\Service;
use App\Models\User;
use App\Notifications\NewEnquiryNotification;
use App\Support\Visitor;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class CreateEnquiry
{
    public function __invoke(array $data, Request $request): Enquiry
    {
        $enquiry = Enquiry::create([
            'name' => $data['name'],
            'phone' => preg_replace('/^(?:\+?254|0)?/', '254', $data['phone']),
            'email' => $data['email'] ?? null,
            'service_id' => Service::where('slug', $data['service'])->value('id'),
            'location' => $data['location'],
            'budget_range' => $data['budget'],
            'timeline' => $data['timeline'],
            'message' => $data['message'] ?? null,
            'source' => 'form',
            'page_url' => substr((string) $request->headers->get('referer'), 0, 500) ?: null,
        ] + Visitor::utm($request));

        foreach ($request->file('photos', []) as $photo) {
            $enquiry->addMedia($photo)->toMediaCollection('attachments');
        }

        $enquiry->notes()->create(['type' => 'system', 'note' => 'Enquiry received from the website quote form.']);

        // Email the admin notification addresses (queued)
        $emails = array_filter((array) setting('leads.notification_emails', []));
        if ($emails) {
            Notification::route('mail', $emails)->notify(new NewEnquiryNotification($enquiry));
        }

        // Bell notification in the admin panel for super admins and sales
        $recipients = User::role(['super_admin', 'sales'])->where('is_active', true)->get();
        FilamentNotification::make()
            ->title('New enquiry '.$enquiry->reference)
            ->body($enquiry->name.' · '.($enquiry->service?->title ?? 'General').' · '.$enquiry->location)
            ->icon('heroicon-o-inbox-arrow-down')
            ->success()
            ->sendToDatabase($recipients);

        return $enquiry;
    }
}
