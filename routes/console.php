<?php

use App\Enums\NewsletterStatus;
use App\Models\Newsletter;
use App\Notifications\DailyDigestNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schedule;

/*
| One cPanel cron job runs everything:
| * * * * * /usr/local/bin/php /home/USERNAME/iconhod/artisan schedule:run >> /dev/null 2>&1
*/

// Process queued emails (enquiry alerts, newsletters) without a long-running worker
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')->everyMinute()->withoutOverlapping();

// Send newsletters scheduled for later
Schedule::call(function () {
    Newsletter::where('status', NewsletterStatus::Scheduled)->where('scheduled_at', '<=', now())
        ->each(fn (Newsletter $n) => $n->dispatchToSubscribers());
})->everyMinute()->name('scheduled-newsletters')->withoutOverlapping();

// 8:00am digest: yesterday's leads and today's follow-ups
Schedule::call(function () {
    $emails = array_filter((array) setting('leads.notification_emails', []));
    if ($emails) {
        Notification::route('mail', $emails)->notify(new DailyDigestNotification);
    }
})->dailyAt('08:00')->timezone('Africa/Nairobi')->name('daily-digest');

Schedule::command('model:prune')->weekly();
Schedule::command('queue:prune-failed --hours=336')->weekly();
