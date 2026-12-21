<?php

namespace Database\Seeders;

use App\Enums\VideoCategory;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Service::exists()) {
            $this->command?->info('Content already seeded, skipping.');

            return;
        }

        // Services --------------------------------------------------------
        foreach (DemoContent::serviceData() as $i => $s) {
            $service = Service::create([
                'title' => $s['title'],
                'slug' => $s['slug'],
                'nav_title' => $s['nav_title'],
                'short_description' => $s['short_description'],
                'intro' => $s['intro'],
                'body' => '<p>'.$s['intro'].'</p><p>Every project starts with a conversation. Tell us what you have in mind, where the site is and when you would like to start, and we will arrange a visit, talk through options and send you a clear, itemised quotation.</p>',
                'included_items' => collect($s['included_items'])->map(fn ($item) => ['item' => $item])->all(),
                'icon' => $s['icon'],
                'whatsapp_message_template' => "Hello ICONHOD, I'm interested in {service}. I'd like to get a quotation. My location is: ",
                'meta_title' => $s['title'].' in Kenya | ICONHOD',
                'meta_description' => Str::limit($s['short_description'].' '.$s['intro'], 155),
                'sort_order' => $i + 1,
                'is_featured' => true,
                'is_active' => true,
            ]);
            foreach (DemoContent::defaultFaqs($s['title']) as $j => $faq) {
                $service->faqs()->create($faq + ['sort_order' => $j]);
            }
            $this->attach($service, $s['image'], 'image', $s['title']);
            $this->attach($service, $s['cover'], 'cover', $s['title']);
        }

        // Projects (demo, with placeholder photos) -------------------------
        foreach (DemoContent::projectData() as $i => $p) {
            $project = Project::create([
                'title' => $p['title'],
                'slug' => $p['slug'],
                'service_id' => Service::where('slug', $p['service'])->value('id'),
                'location' => $p['location'],
                'year' => $p['year'],
                'client_type' => strtolower($p['client_type']),
                'brief' => $p['brief'],
                'solution' => $p['solution'],
                'result' => $p['result'],
                'before_label' => $p['before_label'] ?? 'Before',
                'after_label' => $p['after_label'] ?? 'After',
                'is_featured' => true,
                'is_published' => true,
                'published_at' => now()->subDays($i),
                'sort_order' => $i + 1,
            ]);
            $this->attach($project, $p['cover'], 'cover', $p['title']);
            foreach ($p['gallery'] as $n => $img) {
                $this->attach($project, $img, 'gallery', $p['title'].', image '.($n + 1));
            }
            if ($p['before']) {
                $this->attach($project, $p['before'], 'before', $p['title'].' concept');
                $this->attach($project, $p['after'], 'after', $p['title'].' completed');
            }
        }

        // Videos: placeholder IDs until real YouTube links are added -------
        $videos = [
            ['Project Tour: Contemporary Family Residence', VideoCategory::ProjectTours, 'contemporary-family-residence', true, 'Walk through a finished home from the gate to the rooftop terrace.'],
            ['Five Ceiling Ideas That Change a Room', VideoCategory::DesignTips, 'open-plan-living-makeover', false, 'Gypsum bulkheads, timber slats and hidden lighting, explained.'],
            ['Behind the Build: Foundation to Roof', VideoCategory::BehindTheBuild, 'poolside-villa', false, 'How a build moves from setting out to the final roof sheet.'],
            ['Designing a Kitchen That Works', VideoCategory::DesignTips, 'marble-oak-kitchen', false, 'Layout, storage and finishes for a kitchen you will love to cook in.'],
        ];
        foreach ($videos as $i => [$title, $cat, $project, $featured, $desc]) {
            Video::create([
                'title' => $title, 'youtube_url' => 'VIDEO_ID_HERE', 'youtube_id' => 'VIDEO_ID_HERE', 'category' => $cat,
                'project_id' => Project::where('slug', $project)->value('id'), 'description' => $desc,
                'is_featured' => $featured, 'is_published' => true, 'sort_order' => $i,
            ]);
        }

        // Blog: three DRAFT posts for the team to review and publish -------
        $author = User::role('super_admin')->first();
        foreach (DemoContent::postData() as $p) {
            $category = PostCategory::firstOrCreate(['name' => $p['category']]);
            $post = Post::create([
                'title' => $p['title'], 'slug' => $p['slug'], 'excerpt' => $p['excerpt'], 'body' => $p['body'],
                'post_category_id' => $category->id, 'author_id' => $author?->id,
                'is_published' => false, 'published_at' => null,
                'meta_title' => $p['title'].' | ICONHOD Journal', 'meta_description' => $p['excerpt'],
            ]);
            $this->attach($post, $p['cover'], 'cover', $p['title']);
        }

        // Testimonial placeholder: draft, never shown until real and published
        Testimonial::create([
            'client_name' => '[EDIT] Client name', 'client_role' => 'Homeowner, Nairobi',
            'quote' => '[EDIT] Replace with a real client testimonial, then publish.', 'rating' => 5, 'is_published' => false,
        ]);
    }

    private function attach($model, string $name, string $collection, string $alt): void
    {
        $path = public_path("images/demo/{$name}-1600.webp");
        if (! is_file($path)) {
            return;
        }
        $model->addMedia($path)->preservingOriginal()->withCustomProperties(['alt' => $alt])->toMediaCollection($collection);
    }
}
