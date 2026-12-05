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
    </style>
</head>
<body class="h-full <?php echo e($isDark ? 'bg-neutral-950 text-stone-100' : 'bg-slate-50 text-slate-800'); ?> font-sans antialiased flex flex-col justify-between selection:bg-red-600 selection:text-white transition-colors duration-200">

    <!-- NAVBAR UTAMA -->
    <header class="sticky top-0 z-50 <?php echo e($isDark ? 'bg-neutral-950/90 border-zinc-800' : 'bg-white/90 border-slate-200'); ?> backdrop-blur-md border-b shadow-xs">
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
                            1. Perangkat Saya
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('pelanggan.device.create')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('pelanggan.device.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            1. + Perangkat
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('pelanggan.reservation.create')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('pelanggan.reservation.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        2. Buat Reservasi
                    </a>

                    <a href="<?php echo e(route('pelanggan.service.index')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('pelanggan.service.*') || request()->routeIs('pelanggan.payment.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        3. Service & Tagihan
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
                        1. Reservasi & Invoice
                    </a>

                    <?php if(Route::has('admin.service.index')): ?>
                        <a href="<?php echo e(route('admin.service.index')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.service.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            2. Pantau Servis
                        </a>
                    <?php endif; ?>

                    <a href="<?php echo e(route('admin.payment.index')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.payment.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        <?php echo e(Route::has('admin.service.index') ? '3.' : '2.'); ?> Verifikasi Bayar
                    </a>

                    <a href="<?php echo e(route('admin.inventory.index')); ?>" 
                       class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('admin.inventory.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                        <?php echo e(Route::has('admin.service.index') ? '4.' : '3.'); ?> Stok Inventori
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
                        1. Daftar Tugas Service
                    </a>

                    <?php if(Route::has('teknisi.inventory.index')): ?>
                        <a href="<?php echo e(route('teknisi.inventory.index')); ?>" 
                           class="px-3.5 py-2 rounded-full transition <?php echo e(request()->routeIs('teknisi.inventory.*') ? 'bg-red-600 text-white shadow-xs' : ($isDark ? 'text-stone-300 hover:bg-zinc-800' : 'text-slate-600 hover:bg-white')); ?>">
                            2. Cek Stok Sparepart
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
                    1. Perangkat
                </a>
                <a href="<?php echo e(route('pelanggan.reservation.create')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('pelanggan.reservation.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    2. Buat Reservasi
                </a>
                <a href="<?php echo e(route('pelanggan.service.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('pelanggan.service.*') || request()->routeIs('pelanggan.payment.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    3. Service & Tagihan
                </a>
            <?php elseif(Auth::user()->role == 'admin'): ?>
                <a href="<?php echo e(route('admin.reservation.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('admin.reservation.*') || request()->routeIs('admin.invoice.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    1. Reservasi & Invoice
                </a>
                <a href="<?php echo e(route('admin.payment.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('admin.payment.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    2. Verifikasi Bayar
                </a>
                <a href="<?php echo e(route('admin.inventory.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('admin.inventory.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    3. Stok Inventori
                </a>
            <?php elseif(Auth::user()->role == 'teknisi'): ?>
                <a href="<?php echo e(route('teknisi.service.index')); ?>" 
                   class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('teknisi.service.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                    1. Daftar Tugas Service
                </a>
                <?php if(Route::has('teknisi.inventory.index')): ?>
                    <a href="<?php echo e(route('teknisi.inventory.index')); ?>" 
                       class="px-3 py-1.5 rounded-full transition <?php echo e(request()->routeIs('teknisi.inventory.*') ? 'bg-red-600 text-white' : ($isDark ? 'text-stone-300 bg-zinc-800' : 'text-slate-600 bg-white')); ?>">
                        2. Cek Stok Sparepart
                    </a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col">
        <!-- Flash Notifications -->
        <?php if(session('success')): ?>
            <div class="mb-6 p-4 bg-emerald-950 border-l-4 border-emerald-500 text-emerald-200 rounded-r-lg text-sm shadow-xs">
                ✓ <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="mb-6 p-4 bg-red-950 border-l-4 border-red-600 text-red-200 rounded-r-lg text-sm shadow-xs">
                ✕ <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="mb-6 p-4 bg-red-950 border-l-4 border-red-600 text-red-200 rounded-r-lg text-sm shadow-xs">
                <p class="font-semibold mb-1">Terjadi kesalahan input:</p>
                <ul class="list-disc list-inside text-xs space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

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