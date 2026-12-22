<?php

namespace App\Support;

/**
 * Blog page layouts (how a post looks on the site) and starter templates
 * (a layout plus a ready structure to write into).
 */
class PostTemplates
{
    /** @return array<string, array{label:string, description:string, icon:string}> */
    public static function layouts(): array
    {
        return [
            'classic' => ['label' => 'Classic', 'description' => 'Cover photo, then the article with share buttons beside it.', 'icon' => 'heroicon-o-document-text'],
            'feature' => ['label' => 'Feature story', 'description' => 'Full-screen cover with the title on it, a narrow column and a large first letter.', 'icon' => 'heroicon-o-photo'],
            'guide' => ['label' => 'Guide', 'description' => 'Numbered sections with a contents list that follows the reader.', 'icon' => 'heroicon-o-list-bullet'],
            'gallery' => ['label' => 'Project story', 'description' => 'The article followed by a full-screen photo gallery.', 'icon' => 'heroicon-o-squares-2x2'],
        ];
    }

    public static function layoutOptions(): array
    {
        return array_map(fn ($l) => $l['label'], static::layouts());
    }

    public static function get(string $key): ?array
    {
        return static::all()[$key] ?? null;
    }

    /** @return array<string, array{name:string, description:string, layout:string, title:string, excerpt:string, body:string}> */
    public static function all(): array
    {
        return [
            'blank' => [
                'name' => 'Blank',
                'description' => 'An empty classic article. Start from scratch.',
                'layout' => 'classic',
                'title' => '',
                'excerpt' => '',
                'body' => '',
            ],

            'project-story' => [
                'name' => 'Project story',
                'description' => 'Show off a finished job: the brief, what you did and the result, with a photo gallery.',
                'layout' => 'gallery',
                'title' => '[EDIT] Inside our latest project: the Westlands office fit-out',
                'excerpt' => '[EDIT] How we turned an empty floor into a bright, practical office in [EDIT] weeks.',
                'body' => <<<'HTML'
<p>[EDIT] One or two sentences that set the scene: who the client is, where the project is and what made it special.</p>
<h2>The brief</h2>
<p>[EDIT] What the client wanted, and the problem they needed solved. Mention the budget range or timeline if they are happy to share it.</p>
<h2>Our approach</h2>
<p>[EDIT] How we planned it: the design idea, the materials we chose and why.</p>
<ul>
<li>[EDIT] Gypsum ceiling with concealed lighting</li>
<li>[EDIT] Custom cabinetry and storage</li>
<li>[EDIT] Flooring and finishes</li>
</ul>
<h2>The result</h2>
<p>[EDIT] What the space is like now and how the client uses it.</p>
<blockquote><p>[EDIT] A short quote from the client about the finished space.</p></blockquote>
<p>[EDIT] Add the photos in the Gallery box on the right: they appear below the article and open full screen.</p>
HTML,
            ],

            'before-after' => [
                'name' => 'Before & after',
                'description' => 'A makeover told in two halves, with photos of the space before and after.',
                'layout' => 'gallery',
                'title' => '[EDIT] Before and after: a tired kitchen made new',
                'excerpt' => '[EDIT] See how we transformed this [EDIT] in [EDIT] weeks.',
                'body' => <<<'HTML'
<p>[EDIT] A quick introduction to the space and the client.</p>
<h2>Before</h2>
<p>[EDIT] What the space was like: what did not work, what the client disliked.</p>
<h2>What we changed</h2>
<ol>
<li>[EDIT] First change and why</li>
<li>[EDIT] Second change and why</li>
<li>[EDIT] Third change and why</li>
</ol>
<h2>After</h2>
<p>[EDIT] The finished space and how it feels now.</p>
<p>[EDIT] Upload the photos in the Gallery box, putting the "before" photos first.</p>
HTML,
            ],

            'how-to' => [
                'name' => 'How-to guide',
                'description' => 'Step-by-step advice. Each heading becomes a numbered step in the contents list.',
                'layout' => 'guide',
                'title' => '[EDIT] How to plan a container home in Kenya: a step-by-step guide',
                'excerpt' => '[EDIT] Everything to think about before you build, from land and approvals to finishes.',
                'body' => <<<'HTML'
<p>[EDIT] Who this guide is for, and what they will know by the end.</p>
<h2>Start with the land and the use</h2>
<p>[EDIT] Step one, explained simply. Add a practical tip from your own projects.</p>
<h2>Agree a budget and timeline</h2>
<p>[EDIT] Step two.</p>
<h2>Design and approvals</h2>
<p>[EDIT] Step three.</p>
<h2>Build and finishes</h2>
<p>[EDIT] Step four.</p>
<h2>Common mistakes to avoid</h2>
<ul>
<li>[EDIT] Mistake one</li>
<li>[EDIT] Mistake two</li>
<li>[EDIT] Mistake three</li>
</ul>
<h2>Next steps</h2>
<p>[EDIT] Invite the reader to book a free consultation or send their plans on WhatsApp.</p>
HTML,
            ],

            'cost-guide' => [
                'name' => 'Cost guide',
                'description' => 'Explain what a job costs and why, with ways to save. Readers search for these.',
                'layout' => 'guide',
                'title' => '[EDIT] How much does a gypsum ceiling cost in Kenya?',
                'excerpt' => '[EDIT] Typical prices, what drives the cost and how to get the best value.',
                'body' => <<<'HTML'
<p>[EDIT] One paragraph answering the question straight away, with a typical price range.</p>
<h2>Typical prices</h2>
<ul>
<li><strong>[EDIT] Small room:</strong> KES [EDIT] to [EDIT]</li>
<li><strong>[EDIT] Medium room:</strong> KES [EDIT] to [EDIT]</li>
<li><strong>[EDIT] Large or complex design:</strong> KES [EDIT] and above</li>
</ul>
<h2>What affects the cost</h2>
<p>[EDIT] Materials, design complexity, lighting, site access, timeline.</p>
<h2>Ways to save without cutting corners</h2>
<ul>
<li>[EDIT] Tip one</li>
<li>[EDIT] Tip two</li>
</ul>
<h2>Get an exact quote</h2>
<p>[EDIT] Every space is different: invite the reader to request a free site visit and itemised quotation.</p>
HTML,
            ],

            'ideas' => [
                'name' => 'Ideas & inspiration',
                'description' => 'A list of ideas with a photo for each. Bold and visual, good for sharing.',
                'layout' => 'feature',
                'title' => '[EDIT] 7 gypsum ceiling ideas for a modern Kenyan home',
                'excerpt' => '[EDIT] Fresh ideas for living rooms, bedrooms and offices, from projects we have built.',
                'body' => <<<'HTML'
<p>[EDIT] A short, inviting introduction: why this topic matters and what the reader will find.</p>
<h2>1. [EDIT] First idea</h2>
<p>[EDIT] Describe the idea and where it works best. Add a photo below this paragraph with the image button.</p>
<h2>2. [EDIT] Second idea</h2>
<p>[EDIT] Description.</p>
<h2>3. [EDIT] Third idea</h2>
<p>[EDIT] Description.</p>
<h2>4. [EDIT] Fourth idea</h2>
<p>[EDIT] Description.</p>
<h2>Which one suits your space?</h2>
<p>[EDIT] Close by inviting readers to send a photo of their room for free advice.</p>
HTML,
            ],

            'news' => [
                'name' => 'News & announcement',
                'description' => 'Company news: a new service, an award, a new team member or an event.',
                'layout' => 'classic',
                'title' => '[EDIT] We are now offering modular container homes',
                'excerpt' => '[EDIT] A short summary of the news in one sentence.',
                'body' => <<<'HTML'
<p>[EDIT] The news in the first sentence: what is new and why it matters to the reader.</p>
<h2>What this means for you</h2>
<p>[EDIT] The benefit to clients.</p>
<h2>[EDIT] The details</h2>
<p>[EDIT] Dates, locations, prices or how it works.</p>
<p>[EDIT] How to find out more or get in touch.</p>
HTML,
            ],
        ];
    }
}
