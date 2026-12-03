<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use App\Services\TravelAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TripController extends Controller
{
    // 1. Menampilkan form planner
    public function create()
    {
        return view('trips.create');
    }

    // 2. Memproses form, memanggil AI, dan menyimpan ke DB
    public function store(Request $request, TravelAIService $aiService)
    {
        $validated = $request->validate([
            'origin'       => 'required|string|max:100',
            'destination'  => 'required|string|max:100',
            'days'         => 'required|integer|min:1|max:30',
            'budget'       => 'required|numeric|min:100000',
            'travel_style' => 'required|string|max:255',
        ]);

        try {
            // Panggil AI (Service yang kita buat di Fase 2)
            $itinerary = $aiService->generateItinerary($validated);

            // Simpan ke database
            $trip = Trip::create([
                'user_id'      => Auth::id(),
                'destination'  => $validated['destination'],
                'days'         => $validated['days'],
                'budget'       => $validated['budget'],
                'travel_style' => $validated['travel_style'],
                'itinerary'    => $itinerary,
                'slug' => Str::slug($validated['destination']) . '-' . uniqid(),
                'is_public' => true, // Default public
            ]);

            // Redirect ke halaman hasil
            return redirect()->route('trips.show', $trip->slug)
                ->with('success', 'Itinerary berhasil dibuat!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuat itinerary: ' . $e->getMessage())->withInput();
        }
    }

    // 3. Menampilkan hasil itinerary
    public function show($slug)
    {
        $trip = Trip::where('slug', $slug)->firstOrFail();

        // Cek keamanan: Kalau trip private, hanya pemilik yang boleh lihat
        if (!$trip->is_public && Auth::id() !== $trip->user_id) {
            abort(403, 'Kamu tidak punya akses ke trip ini.');
        }

        return view('trips.show', compact('trip'));
    }

    // 4. Menghapus trip (hanya pemilik yang bisa)
    public function destroy(Trip $trip)
    {
        // Pastikan hanya pemilik trip yang bisa menghapus
        if ($trip->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus rencana ini.');
        }

        $destinationName = $trip->destination;
        $trip->delete();

        return redirect()->route('home')
            ->with('success', "Rencana perjalanan ke {$destinationName} berhasil dihapus.");
    }
}
