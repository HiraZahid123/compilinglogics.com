<?php

use App\Http\Controllers\BookingAvailabilityController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ContactPageController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::view('/', 'home')->name('home');
Route::view('/home2', 'home')->name('home2');
Route::redirect('/home3', '/', 301)->name('home3');
Route::view('/services', 'services')->name('services');
Route::view('/work', 'work')->name('work');
Route::get('/work/{slug}', function (string $slug) {
    $projects = [
        'kids-health-club' => ['slug' => 'kids-health-club', 'name' => 'Kids Health Club', 'industry' => 'healthcare', 'label' => 'HEALTHCARE', 'metric' => '-64% Wait Time', 'text' => 'An Australian paediatric healthcare directory with live Google Maps integration, helping parents find and book specialists, GPs and telehealth providers.', 'stack' => ['Laravel', 'Maps', 'Healthcare'], 'image' => 'kids-health-club.webp', 'url' => 'https://kidshealthhub.com.au'],
        'otelogia' => ['slug' => 'otelogia', 'name' => 'Otelogia', 'industry' => 'real-estate', 'label' => 'REAL ESTATE', 'metric' => '3.2x Lead Conversion', 'text' => 'A hospitality and property discovery platform blending hotel listings with curated real-estate investment opportunities.', 'stack' => ['Laravel', 'React', 'PostgreSQL'], 'image' => 'otelogia.webp', 'url' => 'https://ottelogia.com'],
        'forcoach' => ['slug' => 'forcoach', 'name' => 'ForCoach', 'industry' => 'hospitality', 'label' => 'HOSPITALITY', 'metric' => '24/7 Operations', 'text' => 'A multi-studio operating system for instructors, with class scheduling, automated earnings and professional invoicing.', 'stack' => ['Flutter', 'Node.js', 'OpenAI'], 'image' => 'forcoach.webp', 'url' => 'https://forcoach.io'],
        'droppr-ai' => ['slug' => 'droppr-ai', 'name' => 'DropPR.ai', 'industry' => 'fintech', 'label' => 'FINTECH', 'metric' => '-74% Manual Work', 'text' => 'An AI-powered PR platform that turns media inputs into publication-ready releases and distributes them across 1,500+ sites.', 'stack' => ['Python', 'AWS', 'Docker'], 'image' => 'droppr-ai.webp', 'url' => 'https://droppr.ai'],
        'pdf-tools' => ['slug' => 'pdf-tools', 'name' => 'PDF Tools', 'industry' => 'healthcare', 'label' => 'HEALTHCARE', 'metric' => '99.98% Uptime', 'text' => 'A browser-based PDF suite handling document conversion, compression and editing without backend uploads.', 'stack' => ['React Native', 'Node.js', 'Firebase'], 'image' => 'pdf-tools.webp', 'url' => 'https://www.pdftools.net'],
        'jollywitme' => ['slug' => 'jollywitme', 'name' => 'JollyWitMe', 'industry' => 'real-estate', 'label' => 'REAL ESTATE', 'metric' => '24/7 Leasing', 'text' => 'A cloud event ticketing and registration platform built for rapid setup and real-time attendee management.', 'stack' => ['Next.js', 'PostgreSQL', 'OpenAI'], 'image' => 'jollywitme.webp', 'url' => 'https://jollywitme.com'],
    ];

    abort_unless(isset($projects[$slug]), 404);

    return view('case-study', ['project' => $projects[$slug]]);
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
