<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Masuk Admin - MarketPCR</title>
    <link rel="stylesheet" href="{{ asset('css/bloom.css') }}" />
</head>

<body class="inter_7b064e0d-module__MOT0tq__className antialiased admin-latar min-h-screen">
    <section class="py-16 lg:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-md mx-auto">
                <div class="text-center mb-6">
                    <div class="text-3xl tracking-tight text-gray-900">MARKET<span class="text-primary">PCR</span></div>
                    <span class="inline-block mt-2 text-xs font-semibold px-2 py-1 rounded-full status-menunggu">Panel
                        Admin</span>
                </div>

                <div class="rounded-xl border bg-card text-card-foreground shadow">
                    <div class="flex flex-col space-y-1.5 p-6">
                        <div class="tracking-tight text-2xl font-bold text-foreground">Masuk sebagai Admin</div>
                        <p class="text-muted-foreground">Halaman pengelola MarketPCR.</p>
                    </div>

                    <div class="p-6 pt-0">
                        @if (session('success'))
                            <div class="mb-4 rounded-md px-3 py-2 text-sm status-tersedia">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('admin.login.store') }}" method="POST" class="space-y-6">
                            @csrf

                            <div class="space-y-2">
                                <label for="nim" class="text-sm font-medium text-foreground">NIM Admin</label>
                                <input type="text" id="nim" name="nim"
                                    class="flex h-9 w-full rounded-md border px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 md:text-sm bg-background border-border"
                                    placeholder="Masukkan NIM admin" value="{{ old('nim') }}" required>
                                @error('nim')
                                    <p class="text-sm text-destructive">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="password" class="text-sm font-medium text-foreground">Password</label>
                                <input type="password" id="password" name="password"
                                    class="flex h-9 w-full rounded-md border px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:cursor-not-allowed disabled:opacity-50 md:text-sm bg-background border-border"
                                    placeholder="Masukkan password" required>
                            </div>

                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50 shadow h-10 rounded-md px-8 w-full bg-primary text-primary-foreground hover:bg-primary/90">Masuk
                                ke Panel Admin</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>