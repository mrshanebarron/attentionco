<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;

Route::get('/health', fn () => response()->json(['status' => 'ok']))->name('health');

Route::get('/', HomeController::class)->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/work', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/work/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/about', fn () => view('about', [
    'team' => TeamMember::orderBy('sort_order')->get(),
    'testimonials' => Testimonial::featured()->take(3)->get(),
]))->name('about');
Route::get('/contact', fn () => view('contact', [
    'services' => \App\Models\Service::orderBy('sort_order')->get(),
]))->name('contact');
Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', App\Http\Controllers\Admin\DashboardController::class)->name('admin.dashboard');
    Route::get('/inquiries', [App\Http\Controllers\Admin\InquiryController::class, 'index'])->name('admin.inquiries.index');
    Route::patch('/inquiries/{inquiry}', [App\Http\Controllers\Admin\InquiryController::class, 'update'])->name('admin.inquiries.update');
    Route::delete('/inquiries/{inquiry}', [App\Http\Controllers\Admin\InquiryController::class, 'destroy'])->name('admin.inquiries.destroy');
});

require __DIR__.'/auth.php';
