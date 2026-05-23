<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ChannelController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\OutReachController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// --- Public Routes ---
Route::get('/welcome', function () { return view('welcome'); });
Route::get('/', [BlogController::class, 'home'])->name('home');
Route::get('/services', [BlogController::class, 'services'])->name('blogs');
Route::get('/about', [BlogController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::get('/article-view/{slug}', [BlogController::class, 'detail'])->name('blog.show');
Route::get('/privacy-policy', [BlogController::class, 'privacyPolicy'])->name('privacy.policy');
Route::get('/terms-and-conditions', [BlogController::class, 'termsAndConditions'])->name('terms.and.conditions');

// Yeh route bahar nikal diya taake login na maange
Route::post('/contact-submissions/store', [ContactController::class, 'store'])->name('contact.submissions.store');

// --- Dashboard / Admin Routes ---
Route::prefix('/dashboard')->middleware(['auth', 'verified'])->group(function () {
    Route::get('/', [BlogController::class, 'dash'])->name('dashboard');
    
    // Blogs
    Route::get('/allblogs', [BlogController::class, 'index'])->name('blog');
    Route::get('/form', [BlogController::class, 'create'])->name('form');
    Route::post('/store/allblogs', [BlogController::class, 'store'])->name('store.blog');
    Route::get('/admin/blog/{id}/edit', [BlogController::class, 'edit'])->name('edit.blog');
    Route::put('/admin/blog/{id}', [BlogController::class, 'update'])->name('update.blog');
    Route::delete('/admin/blog/{id}', [BlogController::class, 'destroy'])->name('destroy.blog');

    // Leads
    Route::get('/all-leads', [LeadController::class, 'index'])->name('leads');
    Route::get('leadshow/{slug}', [LeadController::class, 'showlead'])->name('show_lead');
    Route::get('/lead/form', [LeadController::class, 'create'])->name('leadform');
    Route::post('/lead/all-leads', [LeadController::class, 'store'])->name('leads.store');
    Route::get('/lead/{slug}/edit', [LeadController::class, 'edit'])->name('lead.edit');
    Route::put('/lead/{slug}', [LeadController::class, 'update'])->name('lead.update');

    // Outreach
    Route::get('/outreach', [ChannelController::class, 'index'])->name('outreach');
    Route::get('/channelForm', [ChannelController::class, 'create'])->name('channelForm');
    Route::post('/outreach/channel', [ChannelController::class, 'store'])->name('outreach.store');
    Route::get('/outreach_page', [OutReachController::class, 'index'])->name('Outreach_page');
    Route::get('/outreach_form', [OutReachController::class, 'create'])->name('Outreach_form');
    Route::post('/outreach_form/store', [OutReachController::class, 'store'])->name('Outreach_form.store');

    // Contact Admin Management (Protected)
    Route::get('/contact_submission', [ContactController::class, 'index'])->name('contact_submission');
    Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('contacts.destroy');

    Route::get('/settings', [BlogController::class, 'settings'])->name('settings');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';