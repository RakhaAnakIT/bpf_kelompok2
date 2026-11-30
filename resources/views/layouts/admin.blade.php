<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Halaman Admin - MarketPCR')</title>
    <link rel="stylesheet" href="{{ asset('css/bloom.css') }}" />
</head>

<body class="inter_7b064e0d-module__MOT0tq__className antialiased admin-latar min-h-screen">

    <aside id="admin-sidebar" class="admin-sidebar">
        <div class="admin-sidebar-kepala">
            <a href="{{ route('admin.dashboard') }}" class="text-2xl tracking-tight text-gray-900">MARKET<span class="text-primary">PCR</span></a>
            <div><span class="inline-block mt-2 text-xs font-semibold px-2 py-1 rounded-full status-menunggu">Halaman Admin</span></div>
        </div>

        <nav class="admin-nav">
            <a href="{{ route('admin.dashboard') }}" class="admin-menu {{ request()->routeIs('admin.dashboard') ? 'admin-menu-aktif' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><rect width="7" height="9" x="3" y="3" rx="1"></rect><rect width="7" height="5" x="14" y="3" rx="1"></rect><rect width="7" height="9" x="14" y="12" rx="1"></rect><rect width="7" height="5" x="3" y="16" rx="1"></rect></svg> <span>Ringkasan</span>
            </a>
            <a href="{{ route('admin.pengguna') }}" class="admin-menu {{ request()->routeIs('admin.pengguna*') ? 'admin-menu-aktif' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg> <span>Pengguna</span>
            </a>
            <a href="{{ route('admin.barang') }}" class="admin-menu {{ request()->routeIs('admin.barang*') ? 'admin-menu-aktif' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path><path d="M12 22V12"></path><path d="m3.3 7 8.7 5 8.7-5"></path></svg> <span>Barang</span>
            </a>
            <a href="{{ route('admin.pesanan') }}" class="admin-menu {{ request()->routeIs('admin.pesanan*') ? 'admin-menu-aktif' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"></path><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"></path><path d="M12 17.5v-11"></path></svg> <span>Pesanan</span>
            </a>
            <a href="{{ route('profil.show') }}" class="admin-menu {{ request()->routeIs('profil.*') ? 'admin-menu-aktif' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><circle cx="12" cy="8" r="5"></circle><path d="M20 21a8 8 0 0 0-16 0"></path></svg> <span>Profil Saya</span>
            </a>
            <a href="{{ route('beranda') }}" target="_blank" class="admin-menu">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><path d="M15 3h6v6"></path><path d="M10 14 21 3"></path><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path></svg> <span>Lihat Website</span>
            </a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="admin-sidebar-kaki">
            @csrf
            <button type="submit" class="admin-menu admin-menu-keluar w-full">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" x2="9" y1="12" y2="12"></line></svg> <span>Keluar</span>
            </button>
        </form>
    </aside>

    {{-- Latar gelap saat sidebar dibuka di HP --}}
    <div id="admin-tirai" class="admin-tirai"></div>

    {{-- ===================== ISI ===================== --}}
    <div class="admin-isi">
        {{-- Topbar --}}
        <header class="admin-topbar">
            <button type="button" id="admin-btn-menu" class="admin-btn-menu" aria-label="Buka menu"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5" aria-hidden="true"><path d="M4 12h16"></path><path d="M4 18h16"></path><path d="M4 6h16"></path></svg></button>
            <div class="text-sm text-muted-foreground">Halaman Admin MarketPCR</div>
            <a href="{{ route('profil.show') }}" class="flex items-center gap-2 rounded-lg px-2 py-1 hover:bg-gray-100 transition-colors" title="Profil Saya">
                @if (auth()->user()->foto_profil)
                    <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="Foto profil" class="avatar">
                @else
                    <span class="avatar avatar-inisial">{{ auth()->user()->inisial() }}</span>
                @endif
                <div class="hidden sm:block text-left leading-tight">
                    <div class="text-sm font-medium text-foreground">{{ auth()->user()->nama }}</div>
                    <div class="text-xs text-muted-foreground">Admin</div>
                </div>
            </a>
        </header>

        <main>
            @yield('content')
        </main>
    </div>

    <script>
        // Buka/tutup sidebar di layar HP
        var sidebar = document.getElementById('admin-sidebar');
        var tirai = document.getElementById('admin-tirai');
        document.getElementById('admin-btn-menu').addEventListener('click', function () {
            sidebar.classList.add('terbuka');
            tirai.classList.add('terbuka');
        });
        tirai.addEventListener('click', function () {
            sidebar.classList.remove('terbuka');
            tirai.classList.remove('terbuka');
        });
    </script>
</body>

</html>
