<?php

namespace App\Support;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

/**
 * Ready-made newsletter campaigns. Each one is a full, on-brand layout with images
 * already in place; the editor swaps text and images and sees a live preview.
 * [EDIT] marks text the team should replace before sending.
 */
class NewsletterPresets
{
    public static function all(): array
    {
        $projects = Project::published()->orderBy('sort_order')->limit(4)->pluck('id')->all();
        $featured = array_slice($projects, 0, 2);
        $services = Service::where('is_active', true)->orderBy('sort_order')->limit(4)->pluck('id')->all();

        return [
            'project-showcase' => [
                'name' => 'Project showcase',
                'description' => 'Show off one finished project: big hero, the story, two detail photos and a link.',
                'template' => 'signature',
                'subject' => 'Just completed: [EDIT] project name',
                'preheader' => 'A look inside our latest home, from the first sketch to the final finish.',
                'content' => [
                    self::block('hero', ['image' => self::image('villa-dusk', 12 / 7), 'eyebrow' => 'Just completed', 'heading' => "[EDIT] Project name\nKaren, Nairobi", 'text' => '[EDIT] One line on what makes this home special.']),
                    self::block('text', ['heading' => 'The brief', 'content' => '<p>[EDIT] What the client wanted, in two or three sentences.</p>']),
                    self::block('image', ['image' => self::image('living-open-plan', 3 / 2), 'caption' => '[EDIT] Caption for this photo', 'url' => '']),
                    self::block('text', ['heading' => 'Our solution', 'content' => '<p>[EDIT] How the team designed and built it. Mention one or two details people will love.</p>']),
                    self::block('image', ['image' => self::image('kitchen-marble', 3 / 2), 'caption' => '[EDIT] Caption for this photo', 'url' => '']),
                    self::block('button', ['label' => 'See the full project', 'url' => url('/projects'), 'style' => 'gold']),
                    self::block('cta', ['heading' => 'Planning something similar?', 'text' => 'Tell us about your project on WhatsApp.', 'label' => 'Get a quote on WhatsApp']),
                ],
            ],
            'monthly-journal' => [
                'name' => 'Monthly journal',
                'description' => 'A regular update: a note from the studio, recent projects and what you do.',
                'template' => 'signature',
                'subject' => 'Inside the studio: [EDIT] month',
                'preheader' => 'New projects, fresh ideas and what we are building next.',
                'content' => [
                    self::block('hero', ['image' => self::image('hero-dusk-residence', 12 / 7), 'eyebrow' => '[EDIT] Month journal', 'heading' => "Homes that feel\nlike you", 'text' => 'What we finished this month, and the details that made them.']),
                    self::block('text', ['heading' => 'From the studio', 'content' => '<p>[EDIT] A short, personal note from the team: what you built, what you learned, what is coming next.</p>']),
                    self::block('projects', ['heading' => 'Recently completed', 'project_ids' => $featured]),
                    self::block('divider', []),
                    self::block('services', ['heading' => 'What we do', 'service_ids' => $services]),
                    self::block('cta', ['heading' => 'Ready to build your dream space?', 'text' => 'Tell us about your project on WhatsApp.', 'label' => 'Get a quote on WhatsApp']),
                ],
            ],
            'design-tips' => [
                'name' => 'Design tips',
                'description' => 'Helpful ideas with a photo for each tip. Great for staying top of mind.',
                'template' => 'signature',
                'subject' => '3 ideas to make your living room feel bigger',
                'preheader' => 'Simple changes our designers use in almost every home.',
                'content' => [
                    self::block('hero', ['image' => self::image('living-cream', 12 / 7), 'eyebrow' => 'Design notes', 'heading' => "Three ideas\nfor calmer spaces", 'text' => 'Simple changes our designers use in almost every home.']),
                    self::block('text', ['heading' => '01 · Let the light travel', 'content' => '<p>[EDIT] Explain the tip in two or three sentences.</p>']),
                    self::block('image', ['image' => self::image('living-neutral', 3 / 2), 'caption' => '', 'url' => '']),
                    self::block('text', ['heading' => '02 · One material, many places', 'content' => '<p>[EDIT] Explain the tip in two or three sentences.</p>']),
                    self::block('image', ['image' => self::image('interior-timber-ceiling', 3 / 2), 'caption' => '', 'url' => '']),
                    self::block('text', ['heading' => '03 · Built-in beats bought-in', 'content' => '<p>[EDIT] Explain the tip in two or three sentences.</p>']),
                    self::block('quote', ['text' => 'Good design is quiet. You feel it before you notice it.', 'author' => 'The ICONHOD studio']),
                    self::block('cta', ['heading' => 'Want this in your home?', 'text' => 'Our designers can visit and advise.', 'label' => 'Talk to a designer']),
                ],
            ],
            'offer' => [
                'name' => 'Offer or announcement',
                'description' => 'Short and bold on the dark Noir look: one message, one button.',
                'template' => 'noir',
                'subject' => '[EDIT] Free design consultation this month',
                'preheader' => '[EDIT] Limited slots. Book yours on WhatsApp.',
                'content' => [
                    self::block('hero', ['image' => self::image('villa-pool-modern', 12 / 7), 'eyebrow' => 'This month only', 'heading' => "[EDIT] Free design\nconsultation", 'text' => '[EDIT] Who it is for, what they get and until when.']),
                    self::block('text', ['heading' => '', 'content' => '<ul><li>[EDIT] What is included</li><li>[EDIT] What is included</li><li>[EDIT] Terms, dates or locations</li></ul>']),
                    self::block('cta', ['heading' => 'Book your slot', 'text' => 'Limited slots each week.', 'label' => 'Book on WhatsApp']),
                ],
            ],
            'new-service' => [
                'name' => 'New service launch',
                'description' => 'Introduce a service with a photo, what is included and your other services.',
                'template' => 'signature',
                'subject' => 'Now offering: [EDIT] service name',
                'preheader' => 'Designed, made and installed by one team.',
                'content' => [
                    self::block('hero', ['image' => self::image('kitchen-white', 12 / 7), 'eyebrow' => 'New from ICONHOD', 'heading' => "[EDIT] Service name", 'text' => '[EDIT] One line on the problem it solves.']),
                    self::block('text', ['heading' => "What's included", 'content' => '<ul><li>[EDIT] Item</li><li>[EDIT] Item</li><li>[EDIT] Item</li></ul>']),
                    self::block('image', ['image' => self::image('chair-corner', 3 / 2), 'caption' => '', 'url' => '']),
                    self::block('button', ['label' => 'Learn more', 'url' => url('/services'), 'style' => 'gold']),
                    self::block('divider', []),
                    self::block('services', ['heading' => 'Also from our team', 'service_ids' => $services]),
                    self::block('cta', ['heading' => 'Get a free quote', 'text' => '', 'label' => 'Chat on WhatsApp']),
                ],
            ],
            'blank' => [
                'name' => 'Start from scratch',
                'description' => 'A headline, a text block and the WhatsApp button. Add anything else you need.',
                'template' => 'signature',
                'subject' => '',
                'preheader' => '',
                'content' => [
                    self::block('hero', ['image' => null, 'eyebrow' => '', 'heading' => 'Your headline here', 'text' => '']),
                    self::block('text', ['heading' => '', 'content' => '<p>Write your message here.</p>']),
                    self::block('cta', ['heading' => 'Ready to build your dream space?', 'text' => '', 'label' => 'Get a quote on WhatsApp']),
                ],
            ],
        ];
    }

    public static function get(string $key): ?array
    {
        return static::all()[$key] ?? null;
    }

    private static function block(string $type, array $data): array
    {
        return ['type' => $type, 'data' => $data];
    }

    /**
     * Email-safe JPG copy of a demo photo on the public disk (created on first use),
     * so it behaves exactly like an uploaded image in the editor.
     */
    public static function image(string $demo, float $ratio = 3 / 2): ?string
    {
        $path = 'newsletter/presets/'.$demo.'-'.($ratio > 1.6 ? 'wide' : 'photo').'.jpg';
        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            return $path;
        }
        $src = public_path("images/demo/{$demo}-1600.webp");
        if (! is_file($src) || ! function_exists('imagecreatefromwebp')) {
            return null;
        }
        $img = imagecreatefromwebp($src);
        // centre-crop to the block's shape, then 1200px wide
        $w = imagesx($img);
        $h = imagesy($img);
        [$cw, $ch] = $w / $h > $ratio ? [(int) round($h * $ratio), $h] : [$w, (int) round($w / $ratio)];
        $crop = imagecrop($img, ['x' => (int) (($w - $cw) / 2), 'y' => (int) (($h - $ch) / 2), 'width' => $cw, 'height' => $ch]);
        $tw = min(1200, $cw);
        $out = imagescale($crop, $tw, (int) round($tw / $ratio), IMG_BICUBIC);
        imagedestroy($crop);
        ob_start();
        imagejpeg($out, null, 82);
        $disk->put($path, ob_get_clean());
        imagedestroy($img);
        imagedestroy($out);

        return $path;
    }
}
