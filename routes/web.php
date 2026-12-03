<?php

use App\Http\Controllers\TripController;
use App\Models\Trip;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Beranda (menggunakan view 'home' yang baru)
Route::get('/', function () {
    $trips = Auth::check()
        ? Trip::where('user_id', Auth::id())->latest()->take(6)->get()
        : collect();

    return view('home', compact('trips'));
})->name('home');

// Halaman publik untuk lihat trip (shareable link)
Route::get('/trip/{slug}', [TripController::class, 'show'])->name('trips.show');

// Rute yang WAJIB login (dilindungi middleware auth)
Route::middleware(['auth'])->group(function () {
    // Dashboard (sementara menampilkan semua trip user, siap diganti UI dashboard baru)
    Route::get('/dashboard', function () {
        $trips = Trip::where('user_id', Auth::id())->latest()->get();
        return view('dashboard', compact('trips'));
    })->name('dashboard');

    // Form planner & proses generate AI
    Route::get('/planner', [TripController::class, 'create'])->name('trips.create');
    Route::post('/planner', [TripController::class, 'store'])
        ->middleware('throttle:5,1') // Maksimal 5 request per 1 menit & wajib login
        ->name('trips.store');
    Route::delete('/trip/{trip}', [TripController::class, 'destroy'])->name('trips.destroy');
});

// Rute bawaan Breeze (login, register, logout, profile, dll)
require __DIR__ . '/auth.php';