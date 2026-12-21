<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.contact', [
            'services' => Service::active()->get(),
            'budgets' => setting('leads.budget_ranges'),
            'timelines' => setting('leads.timelines'),
        ]);
    }
}
