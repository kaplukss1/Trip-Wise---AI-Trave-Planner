<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TravelAIService
{
    public function generateItinerary(array $data)
    {
        // 1. Susun Prompt
        $prompt = "Buatkan itinerary liburan ke {$data['destination']} selama {$data['days']} hari. "
                . "Budget Rp {$data['budget']}. Gaya traveling: {$data['travel_style']}. "
                . "Kembalikan HANYA format JSON valid tanpa markdown, dengan struktur array of objects: "
                . "[{ 'day': 1, 'title': 'Judul Hari', 'activities': [{'time': '08:00', 'activity': 'Nama Kegiatan', 'location': 'Lokasi', 'estimated_cost': 50000}] }]";

        // 2. Panggil API Gemini (Contoh)
        $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash-lite:generateContent?key=" . env('OPENAI_API_KEY'), [
            'contents' => [
                ['parts' => [['text' => $prompt]]]
            ],
            'generationConfig' => [
                'responseMimeType' => 'application/json', // Paksa balasan JSON
            ]
        ]);

        // 3. Ambil teks balasan AI
        $result = $response->json();
        $jsonText = $result['candidates'][0]['content']['parts'][0]['text'] ?? '[]';

        // 4. Ubah teks JSON menjadi Array PHP
        $itinerary = json_decode($jsonText, true);

        return $itinerary ?? []; // Kembalikan array (kosong jika gagal)
    }
}