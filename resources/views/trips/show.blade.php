@extends('layouts.trip')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- Header Hasil -->
    <div class="bg-gradient-to-r from-[#192DEE] to-[#38BDF8] rounded-3xl p-8 text-white mb-10 shadow-lg shadow-[#192DEE]/20 relative overflow-hidden">
        <div class="relative z-10">
            <p class="text-blue-100 font-medium mb-2">Itinerary Perjalanan</p>
            <h1 class="text-4xl font-extrabold mb-4">{{ $trip->destination }}</h1>
            <div class="flex flex-wrap gap-4 text-sm bg-white/20 px-4 py-2 rounded-lg w-fit backdrop-blur-sm">
                <span>📅 {{ $trip->days }} Hari</span>
                <span>💰 Rp {{ number_format($trip->budget, 0, ',', '.') }}</span>
                <span>🎒 {{ ucfirst($trip->travel_style) }}</span>
            </div>
        </div>
        <!-- Dekorasi -->
        <div class="absolute -right-10 -bottom-10 opacity-20 text-9xl">✈️</div>
    </div>

    <!-- Timeline Itinerary -->
    <div class="space-y-6">
        @forelse($trip->itinerary as $day)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Header Hari -->
                <div class="bg-gray-50 border-b border-gray-100 px-6 py-4 flex items-center gap-4">
                    <div class="bg-[#192DEE] text-white w-10 h-10 rounded-full flex items-center justify-center font-bold">
                        {{ $day['day'] ?? $loop->iteration }}
                    </div>
                    <div>
                        <h3 class="font-bold text-lg text-gray-800">{{ $day['title'] ?? 'Hari Ke-'.$loop->iteration }}</h3>
                        @if(isset($day['accommodation']))
                            <p class="text-sm text-gray-500">🏨 {{ $day['accommodation'] }}</p>
                        @endif
                    </div>
                </div>

                <!-- List Aktivitas -->
                <div class="p-6">
                    <div class="space-y-6 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-200 before:to-transparent">
                        @foreach($day['activities'] ?? [] as $activity)
                            <div class="relative flex items-start gap-4">
                                <!-- Waktu -->
                                <div class="w-20 text-right pt-1 flex-shrink-0">
                                    <span class="text-sm font-bold text-[#192DEE] bg-blue-50 px-2 py-1 rounded">{{ $activity['time'] ?? '--:--' }}</span>
                                </div>
                                <!-- Konten Aktivitas -->
                                <div class="flex-grow bg-gray-50 p-4 rounded-xl border border-gray-100">
                                    <h4 class="font-bold text-gray-800">{{ $activity['activity'] ?? 'Aktivitas' }}</h4>
                                    @if(isset($activity['location']))
                                        <p class="text-sm text-gray-600 mt-1">📍 {{ $activity['location'] }}</p>
                                    @endif
                                    @if(isset($activity['description']))
                                        <p class="text-sm text-gray-500 mt-2">{{ $activity['description'] }}</p>
                                    @endif
                                    @if(isset($activity['estimated_cost']))
                                        <p class="text-sm font-semibold text-emerald-600 mt-2">≈ Rp {{ number_format($activity['estimated_cost'], 0, ',', '.') }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-10 bg-white rounded-2xl border border-gray-100">
                <p class="text-gray-500">Maaf, AI gagal menyusun itinerary. Silakan coba lagi.</p>
            </div>
        @endforelse
    </div>

    <!-- Tombol Aksi -->
    <div class="mt-10 flex justify-center gap-4">
        <a href="{{ route('trips.create') }}" class="px-6 py-3 bg-white border border-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition">
            Buat Trip Baru
        </a>
    </div>
</div>
@endsection