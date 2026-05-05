<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Models\Event;

Route::get('/', function () {
    $categories = Category::all();
    $featuredEvents = Event::with('ticketTypes')
        ->where('status', 'published')
        ->where(function($q) {
            $q->whereNull('published_at')->orWhere('published_at', '<=', now());
        })
        ->where(function($q) {
            $q->whereNull('published_until')->orWhere('published_until', '>=', now());
        })
        ->get();
    return view('welcome', compact('categories', 'featuredEvents'));
});

Route::get('/how-it-works', function () {
    $categories = Category::all();
    return view('how-it-works', compact('categories'));
})->name('how-it-works');

// Authenticated Routes
Route::middleware(['auth'])->group(function () {
    
    // Unified Dashboard Entry Point
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;
        if ($role === 'Admin') return redirect()->route('admin.dashboard');
        if ($role === 'Organisateur') return redirect()->route('organisateur.dashboard');
        if ($role === 'Collaborateur') {
            $events = \App\Models\Event::where('user_id', auth()->user()->organizer_id)
                        ->whereIn('status', ['published', 'pending'])
                        ->get();
            return view('dashboard.collaborateur', compact('events'));
        }
        $myOrders = \App\Models\Order::with(['orderItems.ticketType.event', 'tickets'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
            
        return view('dashboard.client', compact('myOrders'));
    })->name('dashboard');

    // Checkout Routes
    Route::post('/checkout/{eventId}', [\App\Http\Controllers\CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/checkout/simulate/{order}', [\App\Http\Controllers\CheckoutController::class, 'simulate'])->name('checkout.simulate');
    Route::get('/checkout/callback/{order}', [\App\Http\Controllers\CheckoutController::class, 'callback'])->name('checkout.callback');

    // Organisateur Dashboard
    Route::get('/organisateur/dashboard', [\App\Http\Controllers\EventController::class, 'index'])
        ->middleware('role:Organisateur')
        ->name('organisateur.dashboard');

    Route::get('/organisateur/collaborateurs', [\App\Http\Controllers\CollaboratorController::class, 'index'])
        ->middleware('role:Organisateur')
        ->name('organisateur.collaborators.index');
    Route::post('/organisateur/collaborateurs', [\App\Http\Controllers\CollaboratorController::class, 'store'])
        ->middleware('role:Organisateur')
        ->name('organisateur.collaborators.store');
    Route::delete('/organisateur/collaborateurs/{id}', [\App\Http\Controllers\CollaboratorController::class, 'destroy'])
        ->middleware('role:Organisateur')
        ->name('organisateur.collaborators.destroy');

    // Event Routes (Creation)
    Route::get('/events/create', [\App\Http\Controllers\EventController::class, 'create'])
        ->middleware('role:Organisateur')
        ->name('events.create');
    
    Route::post('/events/store', [\App\Http\Controllers\EventController::class, 'store'])
        ->middleware('role:Organisateur')
        ->name('events.store');

    Route::get('/events/{slug}/manage', [\App\Http\Controllers\EventController::class, 'manage'])
        ->middleware('role:Organisateur,Admin')
        ->name('events.manage');

    Route::post('/events/{id}/submit-request', [\App\Http\Controllers\EventController::class, 'submitRequest'])
        ->middleware('role:Organisateur')
        ->name('events.submit-request');

    Route::post('/events/{id}/update-tickets', [\App\Http\Controllers\EventController::class, 'updateTickets'])
        ->middleware('role:Organisateur,Admin')
        ->name('events.update-tickets');

    Route::post('/events/{id}/update-publication', [\App\Http\Controllers\EventController::class, 'updatePublication'])
        ->middleware('role:Organisateur,Admin')
        ->name('events.update-publication');

    Route::post('/events/{id}/add-ticket-type', [\App\Http\Controllers\EventController::class, 'addTicketType'])
        ->middleware('role:Organisateur,Admin')
        ->name('events.add-ticket-type');

    Route::get('/events/{id}/scan', [\App\Http\Controllers\EventController::class, 'scanScreen'])
        ->middleware('role:Organisateur,Collaborateur')
        ->name('events.scan');

    Route::post('/tickets/validate', [\App\Http\Controllers\EventController::class, 'validateTicket'])
        ->middleware('role:Organisateur,Collaborateur')
        ->name('tickets.validate');

    // Admin Dashboard
    Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])
        ->middleware('role:Admin')
        ->name('admin.dashboard');

    Route::post('/admin/events/{id}/validate', [\App\Http\Controllers\AdminController::class, 'validateEvent'])
        ->middleware('role:Admin')
        ->name('admin.events.validate');

    Route::post('/admin/events/{id}/reject', [\App\Http\Controllers\AdminController::class, 'rejectEvent'])
        ->middleware('role:Admin')
        ->name('admin.events.reject');

    Route::delete('/admin/events/{id}/delete', [\App\Http\Controllers\AdminController::class, 'deleteEvent'])
        ->middleware('role:Admin')
        ->name('admin.events.delete');

    Route::post('/admin/requests/{id}/approve', [\App\Http\Controllers\AdminController::class, 'approveRequest'])
        ->middleware('role:Admin')
        ->name('admin.requests.approve');

    Route::post('/admin/requests/{id}/reject', [\App\Http\Controllers\AdminController::class, 'rejectRequest'])
        ->middleware('role:Admin')
        ->name('admin.requests.reject');

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');


    Route::post('/organisateur/payout/request/{id}', [\App\Http\Controllers\EventController::class, 'requestPayout'])
        ->middleware('role:Organisateur')
        ->name('organisateur.payout.request');

    // Coupons
    Route::post('/events/{id}/coupons', [\App\Http\Controllers\CouponController::class, 'store'])->name('coupons.store');
    Route::delete('/coupons/{id}', [\App\Http\Controllers\CouponController::class, 'destroy'])->name('coupons.destroy');
    Route::post('/coupons/apply', [\App\Http\Controllers\CouponController::class, 'apply'])->name('coupons.apply');

    Route::post('/admin/payouts/{id}/approve', [\App\Http\Controllers\AdminController::class, 'approvePayout'])
        ->middleware('role:Admin')
        ->name('admin.payouts.approve');

    Route::post('/admin/payouts/{id}/reject', [\App\Http\Controllers\AdminController::class, 'rejectPayout'])
        ->middleware('role:Admin')
        ->name('admin.payouts.reject');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public Event Show (Must be LAST to avoid conflict with /create)
Route::get('/events/{slug}', [\App\Http\Controllers\EventController::class, 'show'])->name('events.show');
Route::get('/categories/{id}', [\App\Http\Controllers\CategoryController::class, 'show'])->name('categories.show');

// Public tickets download
Route::get('/tickets/{reference}/download', [\App\Http\Controllers\TicketController::class, 'downloadPdf'])->name('tickets.download_pdf');
Route::get('/tickets/{reference}', [\App\Http\Controllers\TicketController::class, 'show'])->name('tickets.show_digital');
Route::get('/orders/{id}/receipt', [\App\Http\Controllers\TicketController::class, 'receipt'])->name('orders.receipt');

require __DIR__.'/auth.php';
