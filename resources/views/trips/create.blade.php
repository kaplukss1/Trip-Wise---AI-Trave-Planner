@extends('layouts.trip')

@section('title', 'Buat Rencana Baru — TripWise')

@section('content')
    <div class="max-w-3xl mx-auto w-full" x-data="{
        destination: @js(old('destination', request('prompt', ''))),
        days: {{ old('days', 3) }},
        budget: '{{ old('budget', '2500000') }}',
        transport: 'Mobil Pribadi',
        interests: ['Alam', 'Kuliner', 'Budaya'],
        isSubmitting: false,
        toggleInterest(item) {
            if (this.interests.includes(item)) {
                this.interests = this.interests.filter(i => i !== item);
            } else {
                this.interests.push(item);
            }
        },
        get computedTravelStyle() {
            let style = this.transport;
            if (this.interests.length > 0) {
                style += ' (' + this.interests.join(', ') + ')';
            }
            return style;
        }
    }">

        <div
            class="bg-light-surface-container-lowest rounded-lg p-6 sm:p-8 border border-light-outline-variant/40 shadow-[0_4px_20px_-2px_rgba(15,157,138,0.06),0_2px_6px_-1px_rgba(24,28,29,0.04)] flex flex-col gap-6">
            <!-- Header -->
            <header class="flex items-start justify-between gap-4 border-b border-light-outline-variant/40 pb-5">
                <div class="flex flex-col gap-1">
                    <h1 class="font-headline text-headline-lg text-light-on-surface">Buat Rencana Perjalanan</h1>
                    <p class="font-body text-body-md text-light-on-surface-variant">Lengkapi detail liburanmu agar AI
                        menyusun jadwal terbaik.</p>
                </div>
                <a href="{{ route('home') }}" aria-label="Tutup form"
                    class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container-high transition-colors shrink-0">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </a>
            </header>

            <!-- Validation / Rate Limit Errors -->
            @if ($errors->any())
                <div class="p-4 rounded-md bg-red-50 border border-red-200 text-red-700 text-body-md flex flex-col gap-1">
                    <p class="font-label text-label-lg">Periksa kembali inputmu:</p>
                    <ul class="list-disc list-inside text-body-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('trips.store') }}" method="POST" @submit="isSubmitting = true"
                class="flex flex-col gap-6">
                @csrf
                <!-- Hidden field yang menggabungkan transportasi + minat untuk kolom travel_style -->
                <input type="hidden" name="travel_style" :value="computedTravelStyle">

                <!-- Destination -->
                <!-- Titik Berangkat & Destinasi Tujuan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Titik Berangkat</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true"
                                class="material-symbols-outlined text-[20px] text-brand-orange absolute left-3.5 pointer-events-none">my_location</span>
                            <input type="text" name="origin" value="{{ old('origin') }}" required
                                placeholder="Contoh: Jakarta, Surabaya, Purwokerto"
                                class="w-full pl-11 pr-4 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md placeholder:text-light-outline focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20">
                        </div>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Destinasi Tujuan</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true"
                                class="material-symbols-outlined text-[20px] text-light-primary absolute left-3.5 pointer-events-none">location_on</span>
                            <input type="text" name="destination" x-model="destination" required
                                placeholder="Contoh: Yogyakarta, Bali, Bandung"
                                class="w-full pl-11 pr-4 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md placeholder:text-light-outline focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20">
                        </div>
                    </label>
                </div>

                <!-- Duration & Date Range -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Durasi (Hari)</span>
                        <input type="number" name="days" x-model="days" min="1" max="30" required
                            class="w-full px-4 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md tabular-nums focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Tanggal Berangkat <span
                                class="text-light-outline font-normal">(Opsional)</span></span>
                        <input type="date" name="start_date" value="{{ old('start_date', date('Y-m-d')) }}"
                            class="w-full px-4 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md tabular-nums focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Tanggal Pulang <span
                                class="text-light-outline font-normal">(Opsional)</span></span>
                        <input type="date" name="end_date"
                            value="{{ old('end_date', date('Y-m-d', strtotime('+2 days'))) }}"
                            class="w-full px-4 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md tabular-nums focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20">
                    </label>
                </div>

                <!-- Transport Selector -->
                <div class="flex flex-col gap-2.5">
                    <span class="font-label text-label-md text-light-on-surface">Pilih Moda Transportasi</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div role="button" tabindex="0" @click="transport = 'Motor Pribadi'"
                            :class="transport === 'Motor Pribadi' ? 'border-2 border-brand-blue bg-brand-blue-tint' :
                                'border border-light-outline-variant/70 bg-light-surface-container-lowest hover:border-brand-blue'"
                            class="cursor-pointer text-left rounded-lg p-4 transition-colors flex flex-col gap-2">
                            <span
                                :class="transport === 'Motor Pribadi' ? 'bg-light-primary text-light-on-primary' :
                                    'bg-light-surface-container-low text-light-on-surface-variant'"
                                class="w-10 h-10 rounded-md flex items-center justify-center transition-colors">
                                <span class="material-symbols-outlined text-[22px]">two_wheeler</span>
                            </span>
                            <div>
                                <h3 class="font-title text-title-md text-light-on-surface">Motor Pribadi</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">Hemat &amp; bebas macet</p>
                            </div>
                        </div>

                        <div role="button" tabindex="0" @click="transport = 'Mobil Pribadi'"
                            :class="transport === 'Mobil Pribadi' ? 'border-2 border-brand-blue bg-brand-blue-tint' :
                                'border border-light-outline-variant/70 bg-light-surface-container-lowest hover:border-brand-blue'"
                            class="cursor-pointer text-left rounded-lg p-4 transition-colors flex flex-col gap-2">
                            <span
                                :class="transport === 'Mobil Pribadi' ? 'bg-light-primary text-light-on-primary' :
                                    'bg-light-surface-container-low text-light-on-surface-variant'"
                                class="w-10 h-10 rounded-md flex items-center justify-center transition-colors">
                                <span class="material-symbols-outlined text-[22px]">directions_car</span>
                            </span>
                            <div>
                                <h3 class="font-title text-title-md text-light-on-surface">Mobil Pribadi</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">Nyaman &amp; fleksibel</p>
                            </div>
                        </div>

                        <div role="button" tabindex="0" @click="transport = 'Kendaraan Umum'"
                            :class="transport === 'Kendaraan Umum' ? 'border-2 border-brand-blue bg-brand-blue-tint' :
                                'border border-light-outline-variant/70 bg-light-surface-container-lowest hover:border-brand-blue'"
                            class="cursor-pointer text-left rounded-lg p-4 transition-colors flex flex-col gap-2">
                            <span
                                :class="transport === 'Kendaraan Umum' ? 'bg-light-primary text-light-on-primary' :
                                    'bg-light-surface-container-low text-light-on-surface-variant'"
                                class="w-10 h-10 rounded-md flex items-center justify-center transition-colors">
                                <span class="material-symbols-outlined text-[22px]">train</span>
                            </span>
                            <div>
                                <h3 class="font-title text-title-md text-light-on-surface">Kendaraan Umum</h3>
                                <p class="font-body text-body-sm text-light-on-surface-variant">Bus, kereta, atau pesawat
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Travelers & Budget -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Jumlah Wisatawan</span>
                        <div class="relative flex items-center">
                            <span aria-hidden="true"
                                class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3.5 pointer-events-none">group</span>
                            <input type="number" name="travelers" min="1" value="{{ old('travelers', 2) }}"
                                class="w-full pl-11 pr-14 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md tabular-nums focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20">
                            <span
                                class="absolute right-3.5 font-body text-body-sm text-light-on-surface-variant">Orang</span>
                        </div>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Estimasi Budget Total</span>
                        <div class="relative flex items-center">
                            <span
                                class="font-label text-label-md text-light-on-surface-variant absolute left-3.5 pointer-events-none">Rp</span>
                            <input type="number" name="budget" x-model="budget" min="100000" step="50000"
                                required
                                class="w-full pl-11 pr-4 py-2.5 rounded-md bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface font-body text-body-md tabular-nums focus:border-brand-blue focus:ring-2 focus:ring-brand-blue/20">
                        </div>
                    </label>
                </div>

                <!-- Interests -->
                <div class="flex flex-col gap-2.5">
                    <span class="font-label text-label-md text-light-on-surface">Minat Liburan</span>
                    <div class="flex flex-wrap gap-2.5">
                        @php
                            $interestOptions = [
                                ['label' => 'Alam', 'icon' => 'park'],
                                ['label' => 'Kuliner', 'icon' => 'restaurant'],
                                ['label' => 'Budaya', 'icon' => 'temple_buddhist'],
                                ['label' => 'Belanja', 'icon' => 'shopping_bag'],
                                ['label' => 'Petualangan', 'icon' => 'hiking'],
                            ];
                        @endphp

                        @foreach ($interestOptions as $opt)
                            <button type="button" @click="toggleInterest('{{ $opt['label'] }}')"
                                :aria-pressed="interests.includes('{{ $opt['label'] }}')"
                                :class="interests.includes('{{ $opt['label'] }}') ?
                                    'bg-brand-blue-tint border border-brand-blue text-light-primary' :
                                    'bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface-variant hover:border-brand-blue'"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full transition-colors">
                                <span class="material-symbols-outlined text-[16px]">{{ $opt['icon'] }}</span>
                                <span class="font-label text-label-md">{{ $opt['label'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Submit -->
                <div
                    class="pt-3 border-t border-light-outline-variant/40 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-3">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center justify-center px-5 py-3 rounded-md bg-light-surface-container-low text-light-on-surface-variant hover:bg-light-surface-container transition-colors">
                        <span class="font-label text-label-lg">Batal</span>
                    </a>
                    <button type="submit" :disabled="isSubmitting"
                        :class="isSubmitting ? 'opacity-75 cursor-wait' : 'hover:bg-brand-blue'"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-md bg-light-primary text-light-on-primary transition-colors">
                        <span class="material-symbols-outlined text-[18px]" :class="isSubmitting ? 'animate-spin' : ''"
                            x-text="isSubmitting ? 'progress_activity' : 'auto_awesome'">auto_awesome</span>
                        <span class="font-label text-label-lg"
                            x-text="isSubmitting ? 'AI sedang menyusun rencana...' : 'Generate Itinerary dengan AI'">Generate
                            Itinerary dengan AI</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
