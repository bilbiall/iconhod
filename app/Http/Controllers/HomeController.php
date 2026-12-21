<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $projects = Project::published()->with(['media', 'service'])->get();

        return view('pages.home', [
            'services' => Service::active()->with('media')->get(),
            'featuredProjects' => $projects->where('is_featured', true)->take(6)->values(),
            'videos' => setting('home.show_videos', true) ? Video::published()->with('project.media')->take(4)->get() : collect(),
            'testimonials' => setting('home.show_testimonials', true) ? Testimonial::published()->get() : collect(),
            'posts' => setting('home.show_blog', true) ? Post::published()->with(['media', 'category'])->take(3)->get() : collect(),
            'socialImages' => $projects->flatMap(fn ($p) => $p->gallery)->unique('id')->take(6),
            'beforeAfter' => $projects->first(fn ($p) => $p->before && $p->after),
        ]);
    }
}
