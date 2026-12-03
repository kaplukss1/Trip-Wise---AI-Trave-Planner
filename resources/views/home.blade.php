@extends('layouts.trip')

@section('title', 'Beranda — TripWise')

@section('content')
  <!-- Flash Message Sukses -->
  @if(session('success'))
    <div class="p-4 rounded-md bg-success-container text-on-success-container border border-success/20 flex items-center justify-between gap-3">
      <div class="flex items-center gap-2.5">
        <span class="material-symbols-outlined text-[20px]">check_circle</span>
        <span class="font-label text-label-lg">{{ session('success') }}</span>
      </div>
    </div>
  @endif

  <!-- Greeting & AI Prompt Box -->
  <section class="flex flex-col gap-5" x-data="{ promptText: '' }">
    <div class="flex flex-col gap-1">
      <h1 class="font-headline text-headline-lg text-light-on-surface text-balance">
        Halo, {{ Auth::check() ? explode(' ', Auth::user()->name)[0] : 'Traveler' }}! Mau liburan ke mana?
      </h1>
      <p class="font-body text-body-md text-light-on-surface-variant">
        Tulis destinasi, durasi, atau gaya liburanmu, biar AI menyusun rute dan estimasi biayanya.
      </p>
    </div>

    <div class="bg-light-surface-container-lowest rounded-lg p-4 sm:p-5 border border-light-outline-variant/40 shadow-[0_4px_20px_-2px_rgba(15,157,138,0.06),0_2px_6px_-1px_rgba(24,28,29,0.04)] flex flex-col gap-4">
      <form action="{{ url('/planner') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        <div class="relative flex-1 flex items-center">
          <span aria-hidden="true" class="material-symbols-outlined text-[22px] text-brand-orange absolute left-3.5 pointer-events-none">auto_awesome</span>
          <input 
            type="text" 
            name="prompt"
            x-model="promptText"
            placeholder="Ceritakan rencana liburanmu..." 
            class="w-full pl-11 pr-4 py-3 rounded-md bg-light-surface-container-low border border-light-outline-variant/60 text-light-on-surface font-body text-body-md placeholder:text-light-outline focus:bg-light-surface-container-lowest focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20"
          >
        </div>
        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-md bg-light-primary text-light-on-primary hover:bg-brand-blue transition-colors shrink-0">
          <span class="material-symbols-outlined text-[18px]">auto_awesome</span>
          <span class="font-label text-label-lg">Buat Rencana dengan AI</span>
        </button>
      </form>

      <div class="flex flex-wrap items-center gap-2">
        <span class="font-body text-body-sm text-light-on-surface-variant mr-1">Coba ide cepat:</span>
        <button type="button" @click="promptText = '3 hari di Jogja naik kereta'" class="px-3 py-1.5 rounded-full bg-brand-blue-tint text-light-primary font-label text-label-md hover:bg-light-surface-variant transition-colors">
          3 hari di Jogja naik kereta
        </button>
        <button type="button" @click="promptText = 'Road trip Bandung kulineran'" class="px-3 py-1.5 rounded-full bg-brand-orange-tint text-light-secondary hover:bg-light-secondary-container/30 font-label text-label-md transition-colors">
          Road trip Bandung kulineran
        </button>
        <button type="button" @click="promptText = 'Bromo 2 hari naik motor'" class="px-3 py-1.5 rounded-full bg-light-surface-container text-light-on-surface-variant hover:bg-light-surface-container-high font-label text-label-md transition-colors">
          Bromo 2 hari naik motor
        </button>
      </div>
    </div>
  </section>

  <!-- Destination Cards Section -->
  <section class="flex flex-col gap-5">
    <div class="flex items-center justify-between gap-4">
      <h2 class="font-headline text-headline-md text-light-on-surface">
        Rencana Destinasi Saya
      </h2>
      <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:underline">
        <span>Semua Rencana</span>
        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
      </a>
    </div>

    @if(!isset($trips) || $trips->isEmpty())
      <div class="bg-light-surface-container-lowest rounded-lg p-10 border border-light-outline-variant/40 text-center flex flex-col items-center gap-3">
        <span class="material-symbols-outlined text-[40px] text-light-outline">travel_explore</span>
        <h3 class="font-headline text-headline-sm text-light-on-surface">Belum ada rencana perjalanan</h3>
        <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
          Mulai buat itinerary liburan pertamamu dengan bantuan AI di kolom atas atau klik tombol Rencana Baru.
        </p>
      </div>
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch">
        @foreach($trips as $trip)
          <article class="h-full bg-light-surface-container-lowest rounded-lg overflow-hidden border border-light-outline-variant/40 shadow-[0_4px_20px_-2px_rgba(15,157,138,0.06),0_2px_6px_-1px_rgba(24,28,29,0.04)] flex flex-col">
            <div class="relative h-48 w-full bg-gradient-to-br from-brand-blue-tint to-brand-sky-tint flex items-center justify-center">
              <span class="material-symbols-outlined text-[48px] text-brand-blue/40">landscape</span>
              
              <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-light-surface-container-lowest/95 text-light-on-surface font-label text-label-md shadow-sm">
                {{ $trip->days }} Hari {{ max(0, $trip->days - 1) }} Malam
              </span>

              @if($trip->is_public)
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-md">
                  Publik
                </span>
              @else
                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-label text-label-md">
                  Privat
                </span>
              @endif
            </div>

            <div class="p-5 flex flex-col gap-3 flex-1">
              <header>
                <h3 class="font-headline text-headline-sm text-light-on-surface">{{ $trip->destination }}</h3>
                <p class="font-body text-body-sm text-light-on-surface-variant">
                  Dibuat {{ $trip->created_at->format('d M Y') }}
                </p>
              </header>

              <div class="flex items-center justify-between gap-2 pt-1">
                <span class="inline-flex items-center gap-1.5 font-body text-body-md text-light-on-surface-variant capitalize truncate max-w-[55%]">
                  <span class="material-symbols-outlined text-[18px] text-light-primary shrink-0">explore</span>
                  <span class="truncate">{{ $trip->travel_style }}</span>
                </span>
                <span class="font-title text-title-md text-light-on-surface tabular-nums shrink-0">
                  Rp {{ number_format($trip->budget, 0, ',', '.') }}
                </span>
              </div>

              <!-- Footer Aksi: Lihat Detail & Hapus -->
              <footer class="pt-2 mt-auto flex items-center gap-2">
                <a href="{{ url('/trip/' . $trip->slug) }}" class="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-md bg-brand-blue-tint text-light-primary hover:bg-light-primary hover:text-light-on-primary transition-colors">
                  <span class="font-label text-label-lg">Lihat Detail</span>
                </a>

                <form action="{{ route('trips.destroy', $trip->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus rencana ke {{ addslashes($trip->destination) }}?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" aria-label="Hapus rencana {{ $trip->destination }}" title="Hapus Rencana" class="inline-flex items-center justify-center w-11 h-11 rounded-md bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-[20px]">delete</span>
                  </button>
                </form>
              </footer>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </section>
@endsection