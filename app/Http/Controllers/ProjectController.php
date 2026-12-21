<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::published()->with(['media', 'service'])->get();

        return view('pages.projects.index', [
            'projects' => $projects,
            'categories' => $projects->pluck('service')->filter()->unique('id')->sortBy('sort_order')->values(),
        ]);
    }

    public function show(string $slug): View
    {
        $projects = Project::published()->with(['media', 'service'])->get()->values();
        $index = $projects->search(fn ($p) => $p->slug === $slug);
        abort_if($index === false, 404);
        $count = $projects->count();

        return view('pages.projects.show', [
            'project' => $projects[$index],
            'previous' => $projects[($index - 1 + $count) % $count],
            'next' => $projects[($index + 1) % $count],
        ]);
    }
}
