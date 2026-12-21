<?php

namespace App\Actions;

/**
 * Builds the wa.me URL with a preset, URL-encoded message.
 */
class BuildWhatsappLink
{
    public const DEFAULT_TEMPLATE = "Hello ICONHOD, I'd like to get a quotation for my project. My location is: ";

    public function __invoke(?object $service = null, ?object $project = null, ?string $message = null): string
    {
        $message ??= $this->message($service, $project);
        $number = preg_replace('/\D/', '', (string) setting('contact.whatsapp_number'));

        return "https://wa.me/{$number}?text=".rawurlencode($message);
    }

    public function message(?object $service = null, ?object $project = null): string
    {
        if ($project) {
            return "Hello ICONHOD, I saw your project '{$project->title}' and I'd like something similar.";
        }

        if ($service) {
            $template = $service->whatsapp_message_template ?: self::DEFAULT_TEMPLATE;

            return str_replace('{service}', $service->title, $template);
        }

        return self::DEFAULT_TEMPLATE;
    }
}
