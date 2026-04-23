<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\GoogleOneTapController;
use App\Http\Controllers\ClientProfileController;
use App\Http\Controllers\ContactController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/aboutus', function () {
    return view('aboutus');
})->name('aboutus');

Route::get('/faq', function () {
    return view('faq');
})->name('faq');

Route::middleware(['auth', 'active'])->group(function () {
    // Invoice routes
    Route::resource('companies', \App\Http\Controllers\CompanyController::class);
    Route::resource('clients', \App\Http\Controllers\ClientController::class);
    Route::get('/api/companies/{company}/details', [\App\Http\Controllers\CompanyController::class, 'getDetails'])->name('api.companies.details');
    Route::get('/api/clients/{client}/details', [\App\Http\Controllers\Api\ClientApiController::class, 'getDetails'])->name('api.clients.details');
    Route::post('/clients/{client}/toggle-access', [\App\Http\Controllers\ClientController::class, 'toggleAccess'])->name('clients.toggleAccess');
    Route::post('/clients/{client}/reset-password', [\App\Http\Controllers\ClientController::class, 'resetPassword'])->name('clients.resetPassword');

    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Client Profile
    Route::get('/client/profile', [App\Http\Controllers\ClientProfileController::class, 'show'])->name('client.profile.show');
    Route::put('/client/profile', [ClientProfileController::class, 'update'])->name('client.profile.update');

    Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
    Route::get('/invoices/{invoice}/duplicate', [InvoiceController::class, 'duplicate'])->name('invoices.duplicate');
    Route::post('/invoices/{invoice}/duplicate', [InvoiceController::class, 'storeDuplicate'])->name('invoices.storeDuplicate');
    Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');
    Route::get('/invoices/{invoice}/generate-pdf', [InvoiceController::class, 'generatePdf'])->name('invoices.generatePdf');
    Route::post('/invoices/{invoice}/toggle-lock', [InvoiceController::class, 'toggleLock'])->name('invoices.toggleLock');
    Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');

    // Payment routes
    Route::get('/invoices/{invoice}/payments/create', [PaymentController::class, 'create'])->name('payments.create');
    Route::post('/invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('/payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
    Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
    Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    // Subscriptions
    Route::get('/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('subscriptions.index');
    Route::get('/subscriptions/create', [\App\Http\Controllers\SubscriptionController::class, 'create'])->name('subscriptions.create');
    Route::post('/subscriptions', [\App\Http\Controllers\SubscriptionController::class, 'store'])->name('subscriptions.store');
    Route::get('/subscriptions/sync', [\App\Http\Controllers\SubscriptionController::class, 'sync'])->name('subscriptions.sync');
    Route::get('/subscriptions/{subscription}/edit', [\App\Http\Controllers\SubscriptionController::class, 'edit'])->name('subscriptions.edit');
    Route::put('/subscriptions/{subscription}', [\App\Http\Controllers\SubscriptionController::class, 'update'])->name('subscriptions.update');
    Route::delete('/subscriptions/{subscription}', [\App\Http\Controllers\SubscriptionController::class, 'destroy'])->name('subscriptions.destroy');
    Route::post('/subscriptions/{subscription}/notify', [\App\Http\Controllers\SubscriptionController::class, 'notify'])->name('subscriptions.notify');
});

//Contact
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// Google One Tap authentication
Route::post('/auth/google-onetap', [GoogleOneTapController::class, 'handle'])->name('auth.google-onetap');

require __DIR__.'/auth.php';
