<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/test-email', function () {
    try {
        // Send to your own email address for testing
        Mail::to('hmmitul99@gmail.com')->send(new \App\Mail\TestEmail());
        
        return 'Email sent successfully to hmmitul99@gmail.com!';
    } catch (\Exception $e) {
        // Return detailed error message if something goes wrong
        return 'Email failed to send. Error: ' . $e->getMessage();
    }
});

require __DIR__.'/auth.php';
