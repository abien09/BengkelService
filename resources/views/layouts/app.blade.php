@php
    $isDark = View::hasSection('dark_theme');
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full overflow-x-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BengkelService - Dashboard Manajemen Perbaikan</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: {{ $isDark ? '#0a0a0a' : '#f8fafc' }}; }
        ::-webkit-scrollbar-thumb { background: {{ $isDark ? '#27272a' : '#cbd5e1' }}; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: {{ $isDark ? '#3f3f46' : '#94a3b8' }}; }
        @keyframes popIn {
            0% { opacity: 0; transform: scale(0.92) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-pop-in {
            animation: popIn 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="min-h-full overflow-x-hidden {{ $isDark ? 'bg-neutral-950 text-stone-100' : 'bg-slate-50 text-slate-800' }} font-sans antialiased flex flex-col justify-between selection:bg-red-600 selection:text-white transition-colors duration-200">

    <!-- NAVBAR UTAMA -->
    <header class="sticky top-0 z-40 {{ $isDark ? 'bg-neutral-950/90 border-zinc-800' : 'bg-white/90 border-slate-200' }} backdrop-blur-md border-b shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex justify-between items-center gap-2">
            
            <!-- Brand Logo -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ url('/') }}" class="flex items-baseline gap-1 group">
                    <span class="{{ $isDark ? 'text-stone-100' : 'text-slate-900' }} text-xl sm:text-2xl font-black tracking-tight group-hover:text-red-600 transition">Bengkel</span>
                    <span class="text-red-600 text-xl sm:text-2xl font-black tracking-tight">Service</span>
                </a>
                @auth
                <span class="hidden sm:inline-block px-2.5 py-0.5 bg-red-950/80 text-red-400 text-[10px] sm:text-xs font-semibold rounded-full uppercase tracking-wider border border-red-800/60">
                    {{ Auth::user()->role }}
                </span>
                @endauth
            </div>

            <!-- Navigasi Dinamis Desktop -->
            @auth
            <nav class="hidden lg:flex items-center gap-1 {{ $isDark ? 'bg-zinc-900 border-zinc-800' : 'bg-slate-100/80 border-slate-200/80' }} p-1.5 rounded-full border text-xs font-semibold">
                
                {{-- ================= ALUR PELANGGAN ================= --}}
                @if(Auth::user()->role == 'pelanggan')
                    @if(Route::has('pelanggan.dashboard'))
                        <a href="{{ route('pelanggan.dashboard') }}" 
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('pelanggan.dashboard') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                            Dashboard
                        </a>
                    @endif

                    @if(Route::has('pelanggan.device.index'))
                        <a href="{{ route('pelanggan.device.index') }}" 
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('pelanggan.device.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                            Perangkat Saya
                        </a>
                    @else
                        <a href="{{ route('pelanggan.device.create') }}" 
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('pelanggan.device.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                            + Perangkat
                        </a>
                    @endif

                    <a href="{{ route('pelanggan.reservation.create') }}" 
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('pelanggan.reservation.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                        Buat Reservasi
                    </a>

                    <a href="{{ route('pelanggan.service.index') }}" 
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('pelanggan.service.*') || request()->routeIs('pelanggan.payment.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                        Service & Tagihan
                    </a>

                {{-- ================= ALUR ADMIN ================= --}}
                @elseif(Auth::user()->role == 'admin')
                    @if(Route::has('admin.dashboard'))
                        <a href="{{ route('admin.dashboard') }}" 
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                            Dashboard
                        </a>
                    @endif

                    <a href="{{ route('admin.reservation.index') }}" 
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.reservation.*') || request()->routeIs('admin.invoice.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                        Reservasi & Invoice
                    </a>

                    @if(Route::has('admin.service.index'))
                        <a href="{{ route('admin.service.index') }}" 
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.service.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                            Pantau Servis
                        </a>
                    @endif

                    <a href="{{ route('admin.payment.index') }}" 
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.payment.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                        Verifikasi Bayar
                    </a>

                    <a href="{{ route('admin.inventory.index') }}" 
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.inventory.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                        Stok Inventori
                    </a>

                    @if(Route::has('admin.user.index'))
                        <a href="{{ route('admin.user.index') }}" 
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('admin.user.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                            Kelola User
                        </a>
                    @endif

                {{-- ================= ALUR TEKNISI ================= --}}
                @elseif(Auth::user()->role == 'teknisi')
                    @if(Route::has('teknisi.dashboard'))
                        <a href="{{ route('teknisi.dashboard') }}" 
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('teknisi.dashboard') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                            Dashboard
                        </a>
                    @endif

                    <a href="{{ route('teknisi.service.index') }}" 
                       class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('teknisi.service.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                        Daftar Tugas Service
                    </a>

                    @if(Route::has('teknisi.inventory.index'))
                        <a href="{{ route('teknisi.inventory.index') }}" 
                           class="px-3.5 py-2 rounded-full transition {{ request()->routeIs('teknisi.inventory.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white') }}">
                            Cek Stok Sparepart
                        </a>
                    @endif
                @endif

            </nav>
            @endauth

            <!-- User Profile / Auth Button -->
            <div class="flex items-center gap-2 sm:gap-4">
                @auth
                <div class="flex items-center gap-2 sm:gap-3 pl-2 sm:pl-3 border-l {{ $isDark ? 'border-zinc-800' : 'border-slate-200' }}">
                    <div class="text-right">
                        <a href="{{ route('profile.edit') }}" class="text-xs font-bold hover:text-red-600 transition block max-w-[90px] sm:max-w-none truncate">
                            {{ Auth::user()->name }}
                        </a>
                        <div class="text-[10px] uppercase tracking-wide opacity-70">{{ Auth::user()->role }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-2.5 sm:px-3.5 py-1.5 sm:py-2 bg-red-950/50 hover:bg-red-600 text-red-400 hover:text-white text-xs font-semibold rounded-lg transition border border-red-900/60 hover:border-red-600 cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
                @else
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <a href="{{ route('login') }}" class="px-3 py-1.5 sm:px-4 sm:py-2 text-xs sm:text-sm font-semibold {{ $isDark ? 'text-stone-300' : 'text-slate-700' }} hover:text-red-600 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 sm:px-4 sm:py-2 bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-semibold rounded-lg shadow-sm transition">Daftar</a>
                </div>
                @endauth
            </div>

        </div>

        <!-- NAVIGASI MOBILE / LAYAR KECIL (Lengkap dengan Dashboard) -->
        @auth
        <div class="lg:hidden border-t {{ $isDark ? 'border-zinc-800 bg-zinc-900/90' : 'border-slate-200 bg-slate-100/90' }} px-4 py-2 flex items-center gap-2 overflow-x-auto text-xs font-semibold whitespace-nowrap">
            @if(Auth::user()->role == 'pelanggan')
                @if(Route::has('pelanggan.dashboard'))
                    <a href="{{ route('pelanggan.dashboard') }}" 
                       class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('pelanggan.dashboard') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                        Dashboard
                    </a>
                @endif
                <a href="{{ Route::has('pelanggan.device.index') ? route('pelanggan.device.index') : route('pelanggan.device.create') }}" 
                   class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('pelanggan.device.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                    Perangkat
                </a>
                <a href="{{ route('pelanggan.reservation.create') }}" 
                   class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('pelanggan.reservation.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                    Buat Reservasi
                </a>
                <a href="{{ route('pelanggan.service.index') }}" 
                   class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('pelanggan.service.*') || request()->routeIs('pelanggan.payment.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                    Service & Tagihan
                </a>
            @elseif(Auth::user()->role == 'admin')
                @if(Route::has('admin.dashboard'))
                    <a href="{{ route('admin.dashboard') }}" 
                       class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                        Dashboard
                    </a>
                @endif
                <a href="{{ route('admin.reservation.index') }}" 
                   class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('admin.reservation.*') || request()->routeIs('admin.invoice.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                    Reservasi & Invoice
                </a>
                <a href="{{ route('admin.payment.index') }}" 
                   class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('admin.payment.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                    Verifikasi Bayar
                </a>
                <a href="{{ route('admin.inventory.index') }}" 
                   class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('admin.inventory.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                    Stok Inventori
                </a>
                @if(Route::has('admin.user.index'))
                    <a href="{{ route('admin.user.index') }}" 
                       class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('admin.user.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                        Kelola User
                    </a>
                @endif
            @elseif(Auth::user()->role == 'teknisi')
                @if(Route::has('teknisi.dashboard'))
                    <a href="{{ route('teknisi.dashboard') }}" 
                       class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('teknisi.dashboard') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                        Dashboard
                    </a>
                @endif
                <a href="{{ route('teknisi.service.index') }}" 
                   class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('teknisi.service.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                    Daftar Tugas Service
                </a>
                @if(Route::has('teknisi.inventory.index'))
                    <a href="{{ route('teknisi.inventory.index') }}" 
                       class="px-3 py-1.5 rounded-full transition {{ request()->routeIs('teknisi.inventory.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white') }}">
                        Cek Stok Sparepart
                    </a>
                @endif
            @endif
        </div>
        @endauth
    </header>

    <!-- POP-UP MODAL NOTIFIKASI GLOBAL (SUCCESS / ERROR / VALIDATION) -->
    @if (session('success') || session('error') || $errors->any())
        @php
            $isSuccess = session('success') ? true : false;
        @endphp
        <div id="globalNotificationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs transition-opacity" onclick="if(event.target === this) closeGlobalModal()">
            <div class="animate-pop-in w-full max-w-md {{ $isDark ? 'bg-zinc-900 border-zinc-800 text-stone-100' : 'bg-white border-slate-200 text-slate-800' }} border rounded-2xl shadow-2xl p-6 sm:p-7 relative">
                
                <!-- Tombol Close Pojok Kanan Atas -->
                <button type="button" onclick="closeGlobalModal()" class="absolute top-4 right-4 w-8 h-8 rounded-lg flex items-center justify-center {{ $isDark ? 'text-stone-400 hover:bg-zinc-800 hover:text-white' : 'text-slate-400 hover:bg-slate-100 hover:text-slate-700' }} transition cursor-pointer">
                    ✕
                </button>

                <div class="flex flex-col items-center text-center">
                    @if ($isSuccess)
                        <div class="w-14 h-14 rounded-2xl bg-emerald-500/15 text-emerald-500 border border-emerald-500/30 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-emerald-500 mb-1">[ BERHASIL ]</span>
                        <h3 class="text-lg font-black {{ $isDark ? 'text-white' : 'text-slate-900' }}">Operasi Berhasil</h3>
                        <p class="text-xs sm:text-sm {{ $isDark ? 'text-stone-300' : 'text-slate-600' }} mt-2 leading-relaxed">
                            {{ session('success') }}
                        </p>
                    @else
                        <div class="w-14 h-14 rounded-2xl bg-red-500/15 text-red-500 border border-red-500/30 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                            </svg>
                        </div>
                        <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-red-500 mb-1">[ PERHATIAN ]</span>
                        <h3 class="text-lg font-black {{ $isDark ? 'text-white' : 'text-slate-900' }}">
                            {{ session('error') ? 'Terjadi Kesalahan' : 'Validasi Input Gagal' }}
                        </h3>

                        @if (session('error'))
                            <p class="text-xs sm:text-sm {{ $isDark ? 'text-stone-300' : 'text-slate-600' }} mt-2 leading-relaxed">
                                {{ session('error') }}
                            </p>
                        @endif

                        @if ($errors->any())
                            <ul class="mt-3 w-full text-left text-xs space-y-1.5 p-3.5 rounded-xl {{ $isDark ? 'bg-red-950/40 border border-red-900/60 text-red-200' : 'bg-red-50 border border-red-200 text-red-700' }} list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    @endif

                    <button type="button" onclick="closeGlobalModal()" class="mt-6 w-full py-2.5 px-4 {{ $isSuccess ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20' : 'bg-red-600 hover:bg-red-700 shadow-red-600/20' }} text-white text-xs font-bold rounded-xl shadow-md transition cursor-pointer">
                        Mengerti & Tutup
                    </button>
                </div>
            </div>
        </div>

        <script>
            function closeGlobalModal() {
                const modal = document.getElementById('globalNotificationModal');
                if (modal) modal.remove();
            }
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') closeGlobalModal();
            });
        </script>
    @endif

    <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-full w-full overflow-x-hidden mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-8 flex flex-col">
        <div class="max-w-7xl w-full mx-auto flex-1 flex flex-col md:justify-center">
            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="{{ $isDark ? 'bg-neutral-950 border-zinc-800/80 text-stone-500' : 'bg-white border-slate-200 text-slate-500' }} border-t mt-auto py-6 sm:py-8 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-center sm:text-left gap-3 sm:gap-4">
            <div class="flex flex-wrap justify-center sm:justify-start items-center gap-1.5 sm:gap-2">
                <span class="font-bold {{ $isDark ? 'text-stone-200' : 'text-slate-800' }}">BengkelService</span>
                <span>— Solusi Perbaikan Elektronik Terpercaya</span>
            </div>
            <div class="font-mono text-[11px] opacity-70">
                © {{ date('Y') }} ALL RIGHTS RESERVED
            </div>
        </div>
    </footer>

</body>
</html>