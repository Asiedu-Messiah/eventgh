<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventModerationController;
use App\Http\Controllers\Admin\OrganizerVerificationController;
use App\Http\Controllers\Admin\VenueController as AdminVenueController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MyTicketsController;
use App\Http\Controllers\Organizer\CheckinController;
use App\Http\Controllers\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\Organizer\EventManagementController;
use App\Http\Controllers\TicketPurchaseController;
use Illuminate\Support\Facades\Route;

// --- Public ---
Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

// --- Ticket purchase (guest checkout allowed, matching real-world quick-buy flow) ---
Route::get('/events/{slug}/buy', [TicketPurchaseController::class, 'create'])->name('tickets.purchase');
Route::post('/events/{slug}/buy', [TicketPurchaseController::class, 'store'])->name('tickets.purchase.store');
Route::get('/orders/{orderNumber}/confirmation', [TicketPurchaseController::class, 'confirmation'])->name('tickets.confirmation');

// --- Auth (scaffolded by Breeze — see README) ---
require __DIR__ . '/auth.php';

// --- Post-login redirect target, sent to the right dashboard per role ---
Route::middleware(['auth'])->get('/dashboard', function () {
    $user = auth()->user();

    return match (true) {
        $user->isAdmin() => redirect()->route('admin.dashboard'),
        $user->isOrganizer() => redirect()->route('organizer.dashboard'),
        default => redirect()->route('attendee.tickets'),
    };
})->name('dashboard');

// --- Attendee (requires login) ---
Route::middleware(['auth'])->group(function () {
    Route::get('/my-tickets', [MyTicketsController::class, 'index'])->name('attendee.tickets');
});

// --- Organizer ---
Route::middleware(['auth'])->prefix('organizer')->name('organizer.')->group(function () {
    Route::get('/register', [OrganizerDashboardController::class, 'register'])->name('register');
    Route::post('/register', [OrganizerDashboardController::class, 'storeRegistration'])->name('register.store');
    Route::get('/dashboard', [OrganizerDashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['role:organizer'])->group(function () {
        Route::resource('events', EventManagementController::class)->only(['index', 'create', 'store']);
        Route::post('/events/{event}/publish', [EventManagementController::class, 'publish'])->name('events.publish');
        Route::get('/events/{event}/attendees', [EventManagementController::class, 'attendees'])->name('events.attendees');
        Route::get('/events/{event}/checkin', [CheckinController::class, 'show'])->name('events.checkin');
        Route::post('/events/{event}/checkin/scan', [CheckinController::class, 'scan'])->name('events.checkin.scan');
    });
});

// --- Admin ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/organizers', [OrganizerVerificationController::class, 'index'])->name('organizers.index');
    Route::put('/organizers/{organizer}', [OrganizerVerificationController::class, 'update'])->name('organizers.update');
    Route::post('/organizers/{organizer}/verify', [OrganizerVerificationController::class, 'verify'])->name('organizers.verify');
    Route::post('/organizers/{organizer}/reject', [OrganizerVerificationController::class, 'reject'])->name('organizers.reject');

    Route::get('/events', [EventModerationController::class, 'index'])->name('events.index');
    Route::get('/events/{event}/edit', [EventModerationController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventModerationController::class, 'update'])->name('events.update');
    Route::post('/events/{event}/toggle-featured', [EventModerationController::class, 'toggleFeatured'])->name('events.toggleFeatured');
    Route::post('/events/{event}/cancel', [EventModerationController::class, 'cancel'])->name('events.cancel');

    Route::get('/venues', [AdminVenueController::class, 'index'])->name('venues.index');
    Route::post('/venues', [AdminVenueController::class, 'store'])->name('venues.store');
    Route::put('/venues/{venue}', [AdminVenueController::class, 'update'])->name('venues.update');
    Route::delete('/venues/{venue}', [AdminVenueController::class, 'destroy'])->name('venues.destroy');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
});
