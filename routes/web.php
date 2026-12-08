<?php

use App\Http\Controllers\BookingAvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ContactPageController;
use App\Support\CaseStudyRepository;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::view('/', 'home')->name('home');
Route::view('/home2', 'home')->name('home2');
Route::redirect('/home3', '/', 301)->name('home3');
Route::view('/services', 'services')->name('services');
Route::view('/work', 'work')->name('work');
Route::get('/work/{slug}', function (string $slug) {
    $project = CaseStudyRepository::find($slug);

    abort_unless($project !== null, 404);

    $view = match ($slug) {
        'forcoach' => 'case-study-forcoach',
        'kids-health-club' => 'case-study-kids-health-club',
        default => 'case-study',
    };

    return view($view, [
        'project' => $project,
        'adjacent' => CaseStudyRepository::adjacent($slug),
    ]);
})->name('case-study');
Route::view('/about', 'about')->name('about');
Route::get('/contact', [ContactPageController::class, 'show'])->name('contact');
Route::post('/contact', [ContactMessageController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/bookings/services/{service}/availability', [BookingAvailabilityController::class, 'show'])->name('bookings.availability');
Route::post('/bookings', [BookingController::class, 'store'])->middleware('throttle:5,1')->name('bookings.store');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
