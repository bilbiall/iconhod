<?php

namespace App\Http\Controllers;

use App\Enums\VideoCategory;
use App\Models\Video;
use Illuminate\View\View;

class VideoController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.videos', [
            'videos' => Video::published()->with('project.media')->get(),
            'categories' => VideoCategory::cases(),
        ]);
    }
}
