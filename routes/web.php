<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\WhatsappRedirectController;
use Illuminate\Support\Facades\Route;

Route::middleware('track')->group(function () {
    Route::get('/', HomeController::class)->name('home');

    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');

    Route::get('/videos', VideoController::class)->name('videos');
    Route::view('/about', 'pages.about')->name('about');

    Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

    Route::get('/contact', ContactController::class)->name('contact');
});

Route::post('/enquiries', [EnquiryController::class, 'store'])->middleware('throttle:enquiries')->name('enquiries.store');
Route::view('/privacy-policy', 'pages.privacy')->name('privacy');

Route::get('/go/whatsapp', WhatsappRedirectController::class)->name('whatsapp.go');

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->middleware('throttle:newsletter')->name('newsletter.subscribe');
Route::match(['get', 'post'], '/newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::get('/nl/o/{token}.gif', [NewsletterController::class, 'open'])->name('newsletter.open');
Route::get('/nl/c/{token}', [NewsletterController::class, 'click'])->name('newsletter.click');

// Admin-only newsletter preview (exactly what subscribers will see)
Route::get('/admin-preview/newsletter/{newsletter}', function (\App\Models\Newsletter $newsletter) {
    abort_unless(auth()->user()?->hasAnyAccess(['editor']), 403);

    return response(app(\App\Support\NewsletterRenderer::class)->render($newsletter))->header('X-Robots-Tag', 'noindex');
})->middleware('auth')->name('admin.newsletter.preview');
