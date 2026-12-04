@extends('layouts.app')

@section('title', 'Kontak Kami - MARKETPCR')

@section('content')
@php
    $kontakAdmins = [
        [
            'inisial'   => 'DN',
            'nama'      => 'Daniel',
            'peran'     => 'Admin 1',
            'no_hp'     => '0812-7483-9102',
            'wa_link'   => '6281274839102',
            'email'     => 'daniel25ti@mahasiswa.pcr.ac.id',
            'jam_kerja' => 'Senin - Jumat, 08.00 - 16.00 WIB',
        ],
        [
            'inisial'   => 'DM',
            'nama'      => 'Dimas',
            'peran'     => 'Admin 2',
            'no_hp'     => '0852-6391-4820',
            'wa_link'   => '6285263914820',
            'email'     => 'dimas25ti@mahasiswa.pcr.ac.id',
            'jam_kerja' => 'Senin - Jumat, 08.00 - 16.00 WIB',
        ],
        [
            'inisial'   => 'RK',
            'nama'      => 'Rakha',
            'peran'     => 'Admin 3',
            'no_hp'     => '0821-8504-7269',
            'wa_link'   => '6282185047269',
            'email'     => 'rakha25ti@mahasiswa.pcr.ac.id',
            'jam_kerja' => 'Senin - Jumat, 08.00 - 16.00 WIB',
        ],
    ];
@endphp

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-10">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Hubungi Tim Admin</h1>
        <p class="mt-2 text-sm text-gray-500">Klik nomor HP untuk terhubung ke WhatsApp atau klik email untuk mengirim pesan langsung.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach ($kontakAdmins as $admin)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-md hover:shadow-lg transition-shadow p-8">
                {{-- Header Profil Admin --}}
                <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
                    <div class="w-14 h-14 rounded-full bg-amber-100 text-amber-800 font-bold text-lg flex items-center justify-center shrink-0">
                        {{ $admin['inisial'] }}
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">{{ $admin['nama'] }}</h2>
                        <span class="inline-block mt-1 px-3 py-0.5 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">
                            {{ $admin['peran'] }}
                        </span>
                    </div>
                </div>

                {{-- Detail Informasi Kontak --}}
                <div class="mt-6 space-y-5">
                    {{-- No. HP (Link WhatsApp) --}}
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">No. HP / WhatsApp</p>
                            <a href="https://wa.me/{{ $admin['wa_link'] }}?text=Halo%20{{ urlencode($admin['nama']) }}%2C%20saya%20butuh%20bantuan%20terkait%20MARKETPCR"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="text-sm font-semibold text-gray-800 hover:text-amber-600 transition-colors">
                                {{ $admin['no_hp'] }}
                            </a>
                        </div>
                    </div>

                    {{-- Email (Link Mailto) --}}
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs text-gray-400">Email</p>
                            <a href="mailto:{{ $admin['email'] }}?subject=Bantuan%20MARKETPCR"
                               class="text-sm font-semibold text-gray-800 hover:text-amber-600 transition-colors break-all">
                                {{ $admin['email'] }}
                            </a>
                        </div>
                    </div>

                    {{-- Jam Kerja --}}
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Jam Kerja</p>
                            <p class="text-sm font-semibold text-gray-800">{{ $admin['jam_kerja'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection