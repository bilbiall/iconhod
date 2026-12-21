<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $c = config('iconhod');

        $this->migrator->add('general.site_name', $c['general']['site_name']);
        $this->migrator->add('general.legal_name', $c['general']['legal_name']);
        $this->migrator->add('general.tagline', $c['general']['tagline']);

        foreach (['whatsapp_number', 'phone', 'email', 'address', 'map_query', 'working_hours'] as $k) {
            $this->migrator->add("contact.$k", $c['contact'][$k]);
        }

        foreach (['instagram', 'tiktok', 'youtube', 'facebook', 'linkedin', 'instagram_handle'] as $k) {
            $this->migrator->add("social.$k", $c['social'][$k] ?: null);
        }

        foreach (['eyebrow', 'headline', 'subtext', 'hero_image', 'hero_video', 'stats'] as $k) {
            $this->migrator->add("home.$k", $c['home'][$k]);
        }
        $this->migrator->add('home.show_testimonials', true);
        $this->migrator->add('home.show_videos', true);
        $this->migrator->add('home.show_blog', true);

        $this->migrator->add('leads.budget_ranges', $c['leads']['budget_ranges']);
        $this->migrator->add('leads.timelines', $c['leads']['timelines']);
        $this->migrator->add('leads.notification_emails', array_filter([env('ADMIN_EMAIL')]));
        $this->migrator->add('leads.exit_intent', $c['leads']['exit_intent']);
        $this->migrator->add('leads.newsletter_signup', true);

        $this->migrator->add('seo.default_meta_title', 'ICONHOD | Construction, Architecture & Interior Design in Kenya');
        $this->migrator->add('seo.default_meta_description', 'ICONHOD (Iconic House of Designs) designs and builds homes, interiors, kitchens, container and modular homes across Kenya. One team from the entrance to the finish.');
        $this->migrator->add('seo.og_image', null);
        $this->migrator->add('seo.ga4_measurement_id', null);
        $this->migrator->add('seo.meta_pixel_id', null);
        $this->migrator->add('seo.search_console_verification', null);
        $this->migrator->add('seo.track_page_views', true);

        $this->migrator->add('mail.mailer', 'log');
        $this->migrator->add('mail.host', null);
        $this->migrator->add('mail.port', 465);
        $this->migrator->add('mail.encryption', 'ssl');
        $this->migrator->add('mail.username', null);
        $this->migrator->addEncrypted('mail.password', null);
        $this->migrator->add('mail.from_address', $c['contact']['email']);
        $this->migrator->add('mail.from_name', 'ICONHOD');
        $this->migrator->add('mail.per_minute', 20);
    }
};
