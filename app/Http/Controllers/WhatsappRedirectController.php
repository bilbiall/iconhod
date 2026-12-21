<?php

namespace App\Http\Controllers;

use App\Actions\BuildWhatsappLink;
use App\Actions\TrackWhatsappClick;
use App\Models\Enquiry;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WhatsappRedirectController extends Controller
{
    public function __invoke(Request $request, BuildWhatsappLink $build, TrackWhatsappClick $track): RedirectResponse
    {
        $service = $request->filled('service') ? Service::where('slug', $request->query('service'))->first() : null;
        $project = $request->filled('project') ? Project::where('slug', $request->query('project'))->first() : null;

        $track($request, $service, $project);

        // "Continue on WhatsApp" after the quote form: use that enquiry's prefilled message
        $message = null;
        if ($request->query('source') === 'quote-form' && ($id = $request->session()->get('last_enquiry_id'))) {
            $message = Enquiry::find($id)?->whatsappMessage();
        }

        return redirect()->away($build($service, $project, $message), 302)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
