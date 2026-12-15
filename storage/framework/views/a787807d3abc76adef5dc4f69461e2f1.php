<?php
    $isDark = View::hasSection('dark_theme');
?>
<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BengkelService - Dashboard Manajemen Perbaikan</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: <?php echo e($isDark ? '#0a0a0a' : '#f8fafc'); ?>; }
        ::-webkit-scrollbar-thumb { background: <?php echo e($isDark ? '#27272a' : '#cbd5e1'); ?>; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: <?php echo e($isDark ? '#3f3f46' : '#94a3b8'); ?>; }
        @keyframes popIn {
            0% { opacity: 0; transform: scale(0.92) translateY(10px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }
        .animate-pop-in {
            animation: popIn 0.22s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="h-full <?php echo e($isDark ? 'bg-neutral-950 text-stone-100' : 'bg-slate-50 text-slate-800'); ?> font-sans antialiased flex flex-col justify-between selection:bg-red-600 selection:text-white transition-colors duration-200">

    <!-- NAVBAR UTAMA -->
    <header class="sticky top-0 z-40 <?php echo e($isDark ? 'bg-neutral-950/90 border-zinc-800' : 'bg-white/90 border-slate-200'); ?> backdrop-blur-md border-b shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center">
            
            <!-- Brand Logo -->
            <div class="flex items-center gap-3">
                <a href="<?php echo e(url('/')); ?>" class="flex items-baseline gap-1 group">
                    <span class="<?php echo e($isDark ? 'text-stone-100' : 'text-slate-900'); ?> text-2xl font-black tracking-tight group-hover:text-red-600 transition">Bengkel</span>
                    <span class="text-red-600 text-2xl font-black tracking-tight">Service</span>
                </a>
                <?php if(auth()->guard()->check()): ?>
                <span class="hidden md:inline-block px-2.5 py-0.5 bg-red-950/80 text-red-400 text-xs font-semibold rounded-full uppercase tracking-wider border border-red-800/60">
                    <?php echo e(Auth::user()->role); ?>

                </span>
                <?php endif; ?>
            </div>

            <!-- Navigasi Dinamis Berdasarkan Aktor (Lengkap & Berurutan Sesuai Alur Kerja) -->
            <?php if(auth()->guard()->check()): ?>
            <nav class="hidden lg:flex items-center gap-1 <?php echo e($isDark ? 'bg-zinc-900 border-zinc-800' : 'bg-slate-100/80 border-slate-200/80'); ?> p-1.5 rounded-full border text-xs font-semibold">
                
                
                <?php if(Auth::user()->role == 'pelanggan'): ?>
                    <?php if(Route::has('pelanggan.dashboard')): ?>
                        <a href="<?php echo e(route('pelanggan.dashboard')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('pelanggan.dashboard') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            Dashboard
                        </a>
                    <?php endif; ?>

                    <?php if(Route::has('pelanggan.device.index')): ?>
                        <a href="<?php echo e(route('pelanggan.device.index')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('pelanggan.device.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            Perangkat Saya
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('pelanggan.device.create')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('pelanggan.device.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            + Perangkat
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('pelanggan.reservation.create')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('pelanggan.reservation.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        Buat Reservasi
                    </a>

                    <a href="<?php echo e(route('pelanggan.service.index')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('pelanggan.service.*') || request()->routeIs('pelanggan.payment.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        Service & Tagihan
                    </a>

                
                <?php elseif(Auth::user()->role == 'admin'): ?>
                    <?php if(Route::has('admin.dashboard')): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.dashboard') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            Dashboard
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('admin.reservation.index')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.reservation.*') || request()->routeIs('admin.invoice.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        Reservasi & Invoice
                    </a>

                    <?php if(Route::has('admin.service.index')): ?>
                        <a href="<?php echo e(route('admin.service.index')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.service.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            Pantau Servis
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('admin.payment.index')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.payment.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        Verifikasi Bayar
                    </a>

                    <a href="<?php echo e(route('admin.inventory.index')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.inventory.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        Stok Inventori
                    </a>

                    <?php if(Route::has('admin.user.index')): ?>
                        <a href="<?php echo e(route('admin.user.index')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.user.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            Kelola User
                        </a>
                    <?php endif; ?>

                
                <?php elseif(Auth::user()->role == 'teknisi'): ?>
                    <?php if(Route::has('teknisi.dashboard')): ?>
                        <a href="<?php echo e(route('teknisi.dashboard')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('teknisi.dashboard') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            Dashboard
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('teknisi.service.index')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('teknisi.service.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        Daftar Tugas Service
                    </a>

                    <?php if(Route::has('teknisi.inventory.index')): ?>
                        <a href="<?php echo e(route('teknisi.inventory.index')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('teknisi.inventory.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            Cek Stok Sparepart
                        </a>
                    <?php endif; ?>
                <?php endif; ?>

            </nav>
            <?php endif; ?>

            <!-- User Profile / Auth Button -->
            <div class="flex items-center gap-4">
                <?php if(auth()->guard()->check()): ?>
                <div class="flex items-center gap-3 pl-3 border-l <?php echo e($isDark ? 'border-zinc-800' : 'border-slate-200'); ?>">
                    <div class="text-right hidden sm:block">
                        <a href="<?php echo e(route('profile.edit')); ?>" class="text-xs font-bold hover:text-red-600 transition">
                            <?php echo e(Auth::user()->name); ?>

                        </a>
                        <div class="text-[10px] uppercase tracking-wide opacity-70"><?php echo e(Auth::user()->role); ?></div>
                    </div>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="px-3.5 py-2 bg-red-950/50 hover:bg-red-600 text-red-400 hover:text-white text-xs font-semibold rounded-lg transition border border-red-900/60 hover:border-red-600 cursor-pointer">
                            Keluar
                        </button>
                    </form>
                </div>
                <?php else: ?>
                <div class="flex items-center gap-2">
                    <a href="<?php echo e(route('login')); ?>" class="px-4 py-2 text-sm font-semibold <?php echo e($isDark ? 'text-stone-300' : 'text-slate-700'); ?> hover:text-red-600 transition">Masuk</a>
                    <a href="<?php echo e(route('register')); ?>" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">Daftar</a>
                </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- NAVIGASI MOBILE / LAYAR KECIL -->
        <?php if(auth()->guard()->check()): ?>
        <div class="lg:hidden border-t <?php echo e($isDark ? 'border-zinc-800 bg-zinc-900/90' : 'border-slate-200 bg-slate-100/90'); ?> px-4 py-2.5 flex items-center gap-2 overflow-x-auto text-xs font-semibold whitespace-nowrap">
            <?php if(Auth::user()->role == 'pelanggan'): ?>
                <a href="<?php echo e(Route::has('pelanggan.device.index') ? route('pelanggan.device.index') : route('pelanggan.device.create')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('pelanggan.device.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    Perangkat
                </a>
                <a href="<?php echo e(route('pelanggan.reservation.create')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('pelanggan.reservation.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    Buat Reservasi
                </a>
                <a href="<?php echo e(route('pelanggan.service.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('pelanggan.service.*') || request()->routeIs('pelanggan.payment.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    Service & Tagihan
                </a>
            <?php elseif(Auth::user()->role == 'admin'): ?>
                <a href="<?php echo e(route('admin.reservation.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('admin.reservation.*') || request()->routeIs('admin.invoice.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    Reservasi & Invoice
                </a>
                <a href="<?php echo e(route('admin.payment.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('admin.payment.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    Verifikasi Bayar
                </a>
                <a href="<?php echo e(route('admin.inventory.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('admin.inventory.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    Stok Inventori
                </a>
                <?php if(Route::has('admin.user.index')): ?>
                    <a href="<?php echo e(route('admin.user.index')); ?>" 
                       class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('admin.user.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                        Kelola User
                    </a>
                <?php endif; ?>
            <?php elseif(Auth::user()->role == 'teknisi'): ?>
                <a href="<?php echo e(route('teknisi.service.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('teknisi.service.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    Daftar Tugas Service
                </a>
                <?php if(Route::has('teknisi.inventory.index')): ?>
                    <a href="<?php echo e(route('teknisi.inventory.index')); ?>" 
                       class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('teknisi.inventory.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                        Cek Stok Sparepart
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </header>

    <!-- POP-UP MODAL NOTIFIKASI GLOBAL (SUCCESS / ERROR / VALIDATION) -->
    <?php if(session('success') || session('error') || $errors->any()): ?>
        <?php
            $isSuccess = session('success') ? true : false;
        ?>
        <div id="globalNotificationModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs transition-opacity" onclick="if(event.target === this) closeGlobalModal()">
            <div class="animate-pop-in w-full max-w-md <?php echo e($isDark ? 'bg-zinc-900 border-zinc-800 text-stone-100' : 'bg-white border-slate-200 text-slate-800'); ?> border rounded-2xl shadow-2xl p-6 sm:p-7 relative">
                
                <!-- Tombol Close Pojok Kanan Atas -->
                <button type="button" onclick="closeGlobalModal()" class="absolute top-4 right-4 w-8 h-8 rounded-lg flex items-center justify-center <?php echo e($isDark ? 'text-stone-400 hover:bg-zinc-800 hover:text-white' : 'text-slate-400 hover:bg-slate-100 hover:text-slate-700'); ?> transition cursor-pointer">
                    ✕
                </button>

                <div class="flex flex-col items-center text-center">
                    <!-- Ikon Status -->
                    <?php if($isSuccess): ?>
                        <div class="w-14 h-14 rounded-2xl bg-emerald-500/15 text-emerald-500 border border-emerald-500/30 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-emerald-500 mb-1">[ BERHASIL ]</span>
                        <h3 class="text-lg font-black <?php echo e($isDark ? 'text-white' : 'text-slate-900'); ?>">Operasi Berhasil</h3>
                        <p class="text-xs sm:text-sm <?php echo e($isDark ? 'text-stone-300' : 'text-slate-600'); ?> mt-2 leading-relaxed">
                            <?php echo e(session('success')); ?>

                        </p>
                    <?php else: ?>
                        <div class="w-14 h-14 rounded-2xl bg-red-500/15 text-red-500 border border-red-500/30 flex items-center justify-center mb-4">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                            </svg>
                        </div>
                        <span class="text-[10px] font-mono font-bold uppercase tracking-widest text-red-500 mb-1">[ PERHATIAN ]</span>
                        <h3 class="text-lg font-black <?php echo e($isDark ? 'text-white' : 'text-slate-900'); ?>">
                            <?php echo e(session('error') ? 'Terjadi Kesalahan' : 'Validasi Input Gagal'); ?>

                        </h3>

                        <?php if(session('error')): ?>
                            <p class="text-xs sm:text-sm <?php echo e($isDark ? 'text-stone-300' : 'text-slate-600'); ?> mt-2 leading-relaxed">
                                <?php echo e(session('error')); ?>

                            </p>
                        <?php endif; ?>

                        <?php if($errors->any()): ?>
                            <ul class="mt-3 w-full text-left text-xs space-y-1.5 p-3.5 rounded-xl <?php echo e($isDark ? 'bg-red-950/40 border border-red-900/60 text-red-200' : 'bg-red-50 border border-red-200 text-red-700'); ?> list-disc list-inside">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        <?php endif; ?>
                    <?php endif; ?>

                    <!-- Tombol Konfirmasi Tutup -->
                    <button type="button" onclick="closeGlobalModal()" class="mt-6 w-full py-2.5 px-4 <?php echo e($isSuccess ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/20' : 'bg-red-600 hover:bg-red-700 shadow-red-600/20'); ?> text-white text-xs font-bold rounded-xl shadow-md transition cursor-pointer">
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
    <?php endif; ?>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col">
        <div class="w-full flex-1 flex flex-col justify-center">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="<?php echo e($isDark ? 'bg-neutral-950 border-zinc-800/80 text-stone-500' : 'bg-white border-slate-200 text-slate-500'); ?> border-t mt-auto py-8 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <span class="font-bold <?php echo e($isDark ? 'text-stone-200' : 'text-slate-800'); ?>">BengkelService</span>
                <span>— Solusi Perbaikan Elektronik Terpercaya</span>
            </div>
            <div class="font-mono text-[11px] opacity-70">
                © <?php echo e(date('Y')); ?> ALL RIGHTS RESERVED
            </div>
        </div>
    </footer>

</body>
</html><?php /**PATH /home/abien/belajar/web/BengkelService_utuh/resources/views/layouts/app.blade.php ENDPATH**/ ?>