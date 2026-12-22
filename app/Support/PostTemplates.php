<?php

namespace App\Support;

use App\Models\Project;

/**
 * Blog page layouts (how a post looks on the site) and starter templates: a layout,
 * a cover photo and ready-made content blocks with photos in place. Everything stays
 * editable. [EDIT] marks text to replace before publishing.
 */
class PostTemplates
{
    /** @return array<string, array{label:string, description:string, icon:string}> */
    public static function layouts(): array
    {
        return [
            'classic' => ['label' => 'Classic', 'description' => 'Cover photo, then the article with share buttons beside it.', 'icon' => 'heroicon-o-document-text'],
            'feature' => ['label' => 'Feature story', 'description' => 'Full-screen cover with the title on it, a centred column and a large first letter. Wide photos break out of the column.', 'icon' => 'heroicon-o-photo'],
            'guide' => ['label' => 'Guide', 'description' => 'Every section heading becomes a numbered step, with a contents list that follows the reader.', 'icon' => 'heroicon-o-list-bullet'],
            'gallery' => ['label' => 'Project story', 'description' => 'Centred title and a wide cover photo, made for showing finished work. Wide photos break out of the column.', 'icon' => 'heroicon-o-squares-2x2'],
        ];
    }

    public static function layoutOptions(): array
    {
        return array_map(fn ($l) => $l['label'], static::layouts());
    }

    /** Demo photos that can stand in for a cover until one is uploaded */
    public static function coverOptions(): array
    {
        $names = ['villa-dusk', 'hero-dusk-residence', 'house-timber-facade', 'house-terrace-pool', 'house-minimal-white', 'villa-pool-modern',
            'living-open-plan', 'living-cream', 'living-warm-lounge', 'interior-timber-ceiling', 'kitchen-marble', 'kitchen-white',
            'bedroom-styled', 'office-green', 'office-corridor', 'drawing-plans', 'site-steelwork', 'glass-stair'];

        return collect($names)->mapWithKeys(fn ($n) => [$n => ucfirst(str_replace('-', ' ', $n))])->all();
    }

    public static function get(string $key): ?array
    {
        return static::all()[$key] ?? null;
    }

    /**
     * Starter templates. Block photos are copied to the public disk on first use,
     * so they behave exactly like uploaded photos in the editor.
     *
     * @return array<string, array{name:string, description:string, layout:string, cover:?string, title:string, excerpt:string, content:array}>
     */
    public static function all(): array
    {
        $projects = Project::published()->orderBy('sort_order')->limit(2)->pluck('id')->all();

        return [
            'project-story' => [
                'name' => 'Project story',
                'description' => 'A finished job: key facts, the brief, what you did, a gallery and a client quote.',
                'layout' => 'gallery',
                'cover' => 'office-green',
                'title' => '[EDIT] Inside our latest project: the Westlands office fit-out',
                'excerpt' => '[EDIT] How we turned an empty floor into a bright, practical office in [EDIT] weeks.',
                'content' => [
                    self::block('facts', ['heading' => 'At a glance', 'items' => [
                        ['label' => 'Location', 'value' => '[EDIT] Westlands, Nairobi'],
                        ['label' => 'Size', 'value' => '[EDIT] 450 m²'],
                        ['label' => 'Timeline', 'value' => '[EDIT] 6 weeks'],
                        ['label' => 'Scope', 'value' => '[EDIT] Design, gypsum, joinery, flooring'],
                    ]]),
                    self::block('text', ['heading' => 'The brief', 'content' => '<p>[EDIT] Who the client is, what they wanted and the problem they needed solved. Two or three sentences.</p>']),
                    self::block('image', ['image' => self::image('office-corridor'), 'caption' => '[EDIT] Caption for this photo', 'size' => 'wide']),
                    self::block('text', ['heading' => 'Our approach', 'content' => '<p>[EDIT] How we planned it: the design idea, the materials we chose and why.</p><ul><li>[EDIT] Gypsum ceiling with concealed lighting</li><li>[EDIT] Custom cabinetry and storage</li><li>[EDIT] Flooring and finishes</li></ul>']),
                    self::block('gallery', ['images' => [self::image('office-green'), self::image('living-open-plan'), self::image('interior-timber-ceiling'), self::image('kitchen-white'), self::image('chair-corner')], 'style' => 'mosaic', 'caption' => '[EDIT] Swap these for photos of the finished project']),
                    self::block('text', ['heading' => 'The result', 'content' => '<p>[EDIT] What the space is like now and how the client uses it.</p>']),
                    self::block('quote', ['text' => '[EDIT] A short quote from the client about the finished space.', 'author' => '[EDIT] Client name, company']),
                    self::block('cta', ['heading' => 'Planning something similar?', 'text' => 'Send us your idea on WhatsApp and get honest advice and a free quotation.', 'label' => 'Chat on WhatsApp']),
                ],
            ],

            'before-after' => [
                'name' => 'Before & after',
                'description' => 'A makeover with a drag-to-compare photo, what changed and the finished space.',
                'layout' => 'gallery',
                'cover' => 'kitchen-marble',
                'title' => '[EDIT] Before and after: a tired kitchen made new',
                'excerpt' => '[EDIT] See how we transformed this kitchen in [EDIT] weeks.',
                'content' => [
                    self::block('text', ['heading' => '', 'content' => '<p>[EDIT] A quick introduction to the space and the client.</p>']),
                    self::block('before_after', ['before' => self::image('house-timber-facade-concept'), 'after' => self::image('house-timber-facade'), 'before_label' => 'Before', 'after_label' => 'After', 'caption' => '[EDIT] Drag to compare. Swap in your own before and after photos.']),
                    self::block('text', ['heading' => 'What we changed', 'content' => '<ol><li>[EDIT] First change and why</li><li>[EDIT] Second change and why</li><li>[EDIT] Third change and why</li></ol>']),
                    self::block('image', ['image' => self::image('kitchen-marble'), 'caption' => '[EDIT] The finished space', 'size' => 'wide']),
                    self::block('text', ['heading' => 'The result', 'content' => '<p>[EDIT] How the space feels now and what the client says.</p>']),
                    self::block('cta', ['heading' => 'Ready for your own makeover?', 'text' => 'Send us a photo of your space on WhatsApp for free advice.', 'label' => 'Chat on WhatsApp']),
                ],
            ],

            'how-to' => [
                'name' => 'How-to guide',
                'description' => 'Step-by-step advice. Each section heading becomes a numbered step in the contents list.',
                'layout' => 'guide',
                'cover' => 'house-terrace-pool',
                'title' => '[EDIT] How to plan a container home in Kenya: a step-by-step guide',
                'excerpt' => '[EDIT] Everything to think about before you build, from land and approvals to finishes.',
                'content' => [
                    self::block('text', ['heading' => '', 'content' => '<p>[EDIT] Who this guide is for, and what they will know by the end.</p>']),
                    self::block('text', ['heading' => 'Start with the land and the use', 'content' => '<p>[EDIT] Step one, explained simply.</p>']),
                    self::block('callout', ['style' => 'tip', 'title' => 'Our tip', 'text' => '[EDIT] A practical tip from your own projects.']),
                    self::block('text', ['heading' => 'Agree a budget and timeline', 'content' => '<p>[EDIT] Step two.</p>']),
                    self::block('image', ['image' => self::image('drawing-plans'), 'caption' => '[EDIT] Caption', 'size' => 'column']),
                    self::block('text', ['heading' => 'Design and approvals', 'content' => '<p>[EDIT] Step three.</p>']),
                    self::block('text', ['heading' => 'Build and finishes', 'content' => '<p>[EDIT] Step four.</p>']),
                    self::block('image', ['image' => self::image('site-steelwork'), 'caption' => '[EDIT] Caption', 'size' => 'column']),
                    self::block('text', ['heading' => 'Common mistakes to avoid', 'content' => '<ul><li>[EDIT] Mistake one</li><li>[EDIT] Mistake two</li><li>[EDIT] Mistake three</li></ul>']),
                    self::block('cta', ['heading' => 'Want help with your plans?', 'text' => 'Book a free consultation or send your drawings on WhatsApp.', 'label' => 'Chat on WhatsApp']),
                ],
            ],

            'cost-guide' => [
                'name' => 'Cost guide',
                'description' => 'What a job costs and why, with a price table and ways to save. People search for these.',
                'layout' => 'guide',
                'cover' => 'interior-timber-ceiling',
                'title' => '[EDIT] How much does a gypsum ceiling cost in Kenya?',
                'excerpt' => '[EDIT] Typical prices, what drives the cost and how to get the best value.',
                'content' => [
                    self::block('text', ['heading' => '', 'content' => '<p>[EDIT] Answer the question straight away, with a typical price range.</p>']),
                    self::block('facts', ['heading' => 'Typical prices', 'items' => [
                        ['label' => '[EDIT] Small room', 'value' => 'KES [EDIT] to [EDIT]'],
                        ['label' => '[EDIT] Medium room', 'value' => 'KES [EDIT] to [EDIT]'],
                        ['label' => '[EDIT] Large or complex design', 'value' => 'KES [EDIT] and above'],
                    ]]),
                    self::block('text', ['heading' => 'What affects the cost', 'content' => '<p>[EDIT] Materials, design complexity, lighting, site access, timeline.</p>']),
                    self::block('image', ['image' => self::image('interior-timber-ceiling'), 'caption' => '[EDIT] Caption', 'size' => 'column']),
                    self::block('text', ['heading' => 'Ways to save without cutting corners', 'content' => '<ul><li>[EDIT] Tip one</li><li>[EDIT] Tip two</li></ul>']),
                    self::block('callout', ['style' => 'note', 'title' => 'Prices change', 'text' => '[EDIT] These are guide prices from [EDIT] month year. Every space is different, so ask for an exact quote.']),
                    self::block('cta', ['heading' => 'Get an exact quote', 'text' => 'Request a free site visit and an itemised quotation.', 'label' => 'Get a quote on WhatsApp']),
                ],
            ],

            'ideas' => [
                'name' => 'Ideas & inspiration',
                'description' => 'A list of ideas with a big photo for each. Bold and visual, good for sharing.',
                'layout' => 'feature',
                'cover' => 'living-warm-lounge',
                'title' => '[EDIT] 5 ideas for a warmer, calmer living room',
                'excerpt' => '[EDIT] Fresh ideas from homes we have designed, and how to use them in yours.',
                'content' => [
                    self::block('text', ['heading' => '', 'content' => '<p>[EDIT] A short, inviting introduction: why this topic matters and what the reader will find.</p>']),
                    self::block('text', ['heading' => '1. [EDIT] Let the light travel', 'content' => '<p>[EDIT] Describe the idea and where it works best.</p>']),
                    self::block('image', ['image' => self::image('living-cream'), 'caption' => '', 'size' => 'wide']),
                    self::block('text', ['heading' => '2. [EDIT] One material, many places', 'content' => '<p>[EDIT] Description.</p>']),
                    self::block('image', ['image' => self::image('interior-aframe'), 'caption' => '', 'size' => 'wide']),
                    self::block('text', ['heading' => '3. [EDIT] Built-in beats bought-in', 'content' => '<p>[EDIT] Description.</p>']),
                    self::block('image', ['image' => self::image('living-boho'), 'caption' => '', 'size' => 'wide']),
                    self::block('quote', ['text' => 'Good design is quiet. You feel it before you notice it.', 'author' => 'The Iconic House of Designs studio']),
                    self::block('cta', ['heading' => 'Want this in your home?', 'text' => 'Send a photo of your room for free advice.', 'label' => 'Talk to a designer']),
                ],
            ],

            'news' => [
                'name' => 'News & announcement',
                'description' => 'Company news: a new service, an award, a new team member or an event.',
                'layout' => 'classic',
                'cover' => 'house-timber-facade',
                'title' => '[EDIT] We are now building modular container homes',
                'excerpt' => '[EDIT] A short summary of the news in one sentence.',
                'content' => [
                    self::block('text', ['heading' => '', 'content' => '<p>[EDIT] The news in the first sentence: what is new and why it matters to the reader.</p>']),
                    self::block('image', ['image' => self::image('house-cladding'), 'caption' => '[EDIT] Caption', 'size' => 'column']),
                    self::block('text', ['heading' => 'What this means for you', 'content' => '<p>[EDIT] The benefit to clients.</p>']),
                    self::block('text', ['heading' => '[EDIT] The details', 'content' => '<p>[EDIT] Dates, locations, prices or how it works.</p>']),
                    self::block('projects', ['heading' => 'Recent work', 'project_ids' => $projects]),
                    self::block('cta', ['heading' => 'Want to know more?', 'text' => 'Ask us anything on WhatsApp.', 'label' => 'Chat on WhatsApp']),
                ],
            ],

            'blank' => [
                'name' => 'Start from scratch',
                'description' => 'One text block and the WhatsApp box. Add photos and other blocks as you need them.',
                'layout' => 'classic',
                'cover' => null,
                'title' => '',
                'excerpt' => '',
                'content' => [
                    self::block('text', ['heading' => '', 'content' => '<p>Start writing here.</p>']),
                    self::block('cta', ['heading' => 'Planning a project like this?', 'text' => 'Send us your idea on WhatsApp and get honest advice and a free quotation.', 'label' => 'Chat on WhatsApp']),
                ],
            ],
        ];
    }

    private static function block(string $type, array $data): array
    {
        return ['type' => $type, 'data' => $data];
    }

    /** A demo photo as a real file on the public disk (shared with the newsletter templates) */
    private static function image(string $demo): ?string
    {
        return NewsletterPresets::image($demo, 3 / 2);
    }
}
