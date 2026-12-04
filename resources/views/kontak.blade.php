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

<div class="bg-background">
    
    <section class="py-16 lg:py-24 bg-gradient-to-br from-primary/5 to-accent/5">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <h1 class="text-4xl lg:text-6xl font-bold text-foreground mb-6">
                    Hubungi Tim <span class="text-primary">Admin</span>
                </h1>
                <p class="text-lg text-muted-foreground max-w-2xl mx-auto">
                    Klik nomor HP untuk terhubung ke WhatsApp atau klik email untuk mengirim pesan langsung.
                </p>
            </div>
        </div>
    </section>

    <section class="py-16 lg:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="kontak-grid">
                @foreach ($kontakAdmins as $admin)
                    <div class="bubble-admin">
                        
                        <div class="flex items-center gap-4">
                            <div class="bubble-inisial">{{ $admin['inisial'] }}</div>
                            <div class="min-w-0">
                                <h2 class="text-lg font-semibold text-foreground">{{ $admin['nama'] }}</h2>
                                <span class="bubble-label">{{ $admin['peran'] }}</span>
                            </div>
                        </div>

                        <div class="bubble-garis"></div>

                        
                        <div class="space-y-4">
                            
                            <div class="flex items-start gap-3">
                                <div class="p-2 bg-primary/10 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone h-5 w-5 text-primary" aria-hidden="true"><path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"></path></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs text-muted-foreground">No. HP / WhatsApp</div>
                                    <a href="https://wa.me/{{ $admin['wa_link'] }}?text=Halo%20{{ urlencode($admin['nama']) }}%2C%20saya%20butuh%20bantuan%20terkait%20MARKETPCR"
                                        target="_blank" rel="noopener noreferrer"
                                        class="text-sm font-medium text-foreground hover:text-primary transition-colors bubble-teks">
                                        {{ $admin['no_hp'] }}
                                    </a>
                                </div>
                            </div>

                            
                            <div class="flex items-start gap-3">
                                <div class="p-2 bg-primary/10 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail h-5 w-5 text-primary" aria-hidden="true"><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path><rect x="2" y="4" width="20" height="16" rx="2"></rect></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs text-muted-foreground">Email</div>
                                    <a href="mailto:{{ $admin['email'] }}?subject=Bantuan%20MARKETPCR"
                                        class="text-sm font-medium text-foreground hover:text-primary transition-colors bubble-teks">
                                        {{ $admin['email'] }}
                                    </a>
                                </div>
                            </div>

                            
                            <div class="flex items-start gap-3">
                                <div class="p-2 bg-primary/10 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock h-5 w-5 text-primary" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs text-muted-foreground">Jam Kerja</div>
                                    <div class="text-sm font-medium text-foreground bubble-teks">{{ $admin['jam_kerja'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
