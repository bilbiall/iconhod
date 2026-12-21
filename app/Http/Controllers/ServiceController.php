<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Service;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('pages.services.index', ['services' => Service::active()->with('media')->get()]);
    }

    public function show(string $slug): View
    {
        $service = Service::where('slug', $slug)->where('is_active', true)->with(['faqs', 'media'])->firstOrFail();

        return view('pages.services.show', [
            'service' => $service,
            'projects' => Project::published()->where('service_id', $service->id)->with(['media', 'service'])->take(4)->get(),
            'related' => Service::active()->whereKeyNot($service->id)->with('media')->inRandomOrder()->take(3)->get(),
        ]);
    }
}
