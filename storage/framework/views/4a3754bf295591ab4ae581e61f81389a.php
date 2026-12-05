<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-8">
    
    <!-- 1. Header Banner Dashboard -->
    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="w-2.5 h-2.5 rounded-full bg-red-600 animate-pulse"></span>
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-red-600">[ PANEL ADMINISTRATOR OPERASIONAL ]</span>
            </div>
            <h1 class="text-3xl font-black text-slate-900">Pusat Kendali BengkelService</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau antrean reservasi pelanggan, penugasan teknisi, ketersediaan suku cadang, dan validasi transaksi keuangan.</p>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right hidden sm:block font-mono text-xs text-slate-500">
                <div><?php echo e(date('l, d F Y')); ?></div>
                <div class="text-slate-900 font-bold">Studio Status: <span class="text-emerald-600">AKTIF / BUKA</span></div>
            </div>
        </div>
    </div>

    <!-- 2. Kartu Metrik Menggunakan Komponen Reusable -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'Reservasi Baru','value' => $totalReservations ?? 0,'subtitle' => 'Menunggu penugasan','icon' => 'inbox','color' => 'amber']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Reservasi Baru','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($totalReservations ?? 0),'subtitle' => 'Menunggu penugasan','icon' => 'inbox','color' => 'amber']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'Service Aktif','value' => $activeServices ?? 0,'subtitle' => 'Sedang dikerjakan teknisi','icon' => 'wrench','color' => 'blue']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Service Aktif','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($activeServices ?? 0),'subtitle' => 'Sedang dikerjakan teknisi','icon' => 'wrench','color' => 'blue']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'Verifikasi Bayar','value' => $pendingPayments ?? 0,'subtitle' => 'Cek bukti transfer','icon' => 'money','color' => 'red']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Verifikasi Bayar','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pendingPayments ?? 0),'subtitle' => 'Cek bukti transfer','icon' => 'money','color' => 'red']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stat-card','data' => ['title' => 'Stok Part Kritis','value' => $lowStockItems ?? 0,'subtitle' => 'Perlu restock segera','icon' => 'box','color' => 'emerald']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stat-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Stok Part Kritis','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($lowStockItems ?? 0),'subtitle' => 'Perlu restock segera','icon' => 'box','color' => 'emerald']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $attributes = $__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__attributesOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682)): ?>
<?php $component = $__componentOriginal527fae77f4db36afc8c8b7e9f5f81682; ?>
<?php unset($__componentOriginal527fae77f4db36afc8c8b7e9f5f81682); ?>
<?php endif; ?>
        </div>

    <!-- 3. Akses Menu Utama (Main Action Grid) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Action 1: Reservasi & Teknisi -->
        <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-xs hover:border-red-500 transition group flex flex-col justify-between">
            <div class="space-y-3">
                <div class="w-12 h-12 bg-slate-900 text-white rounded-xl flex items-center justify-center text-xl group-hover:bg-red-600 transition">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clipboard','class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clipboard','class' => 'h-6 w-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Reservasi & Penugasan Teknisi</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Kelola reservasi masuk dari pelanggan, verifikasi keluhan awal, dan tentukan teknisi yang bertanggung jawab.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="<?php echo e(route('admin.reservation.index')); ?>" class="text-xs font-bold text-red-600 group-hover:text-red-700 flex items-center gap-1">
                    <span>Kelola Reservasi</span>
                    <span>→</span>
                </a>
                <span class="text-[10px] font-mono px-2 py-0.5 bg-slate-100 text-slate-600 rounded">Antrean Utama</span>
            </div>
        </div>

        <!-- Action 2: Inventori & Sparepart -->
        <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-xs hover:border-red-500 transition group flex flex-col justify-between">
            <div class="space-y-3">
                <div class="w-12 h-12 bg-slate-900 text-white rounded-xl flex items-center justify-center text-xl group-hover:bg-red-600 transition">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'puzzle','class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'puzzle','class' => 'h-6 w-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Stok Inventori & Suku Cadang</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Atur ketersediaan sparepart (HP, Laptop, PC, Monitor, Tablet), harga satuan, dan pemotongan stok otomatis.
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="<?php echo e(route('admin.inventory.index')); ?>" class="text-xs font-bold text-red-600 group-hover:text-red-700 flex items-center gap-1">
                    <span>Kelola Inventori</span>
                    <span>→</span>
                </a>
                <span class="text-[10px] font-mono px-2 py-0.5 bg-slate-100 text-slate-600 rounded">Auto Deduct</span>
            </div>
        </div>

        <!-- Action 3: Verifikasi Keuangan -->
        <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-xs hover:border-red-500 transition group flex flex-col justify-between">
            <div class="space-y-3">
                <div class="w-12 h-12 bg-slate-900 text-white rounded-xl flex items-center justify-center text-xl group-hover:bg-red-600 transition">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'card','class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'card','class' => 'h-6 w-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Verifikasi Pembayaran Transfer</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Validasi bukti pembayaran dari pelanggan, pastikan pelunasan invoice (Part + Jasa Flat Rp 50.000).
                </p>
            </div>
            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                <a href="<?php echo e(route('admin.payment.index')); ?>" class="text-xs font-bold text-red-600 group-hover:text-red-700 flex items-center gap-1">
                    <span>Cek Pembayaran</span>
                    <span>→</span>
                </a>
                <span class="text-[10px] font-mono px-2 py-0.5 bg-slate-100 text-slate-600 rounded">Verifikasi BCA</span>
            </div>
        </div>

    </div>

    <!-- 4. Area Informasi Tambahan (System Rules & Quick Guidelines) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Peringatan Aturan Bisnis Admin -->
        <div class="lg:col-span-2 bg-slate-900 text-white p-8 rounded-2xl shadow-md space-y-4">
            <div class="flex items-center gap-2 text-red-500 font-mono text-xs font-bold uppercase">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                <span>Standar Operasional Prosedur Admin</span>
            </div>
            <h3 class="text-xl font-bold">Aturan Penting Alur Kerja BengkelService</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-300 pt-2">
                <div class="p-3 bg-slate-800/80 rounded-xl border border-slate-700/60">
                    <strong class="text-white block mb-1">1. Penugasan Teknisi:</strong>
                    Setiap reservasi masuk harus dipasangkan dengan teknisi sebelum proses perbaikan dimulai.
                </div>
                <div class="p-3 bg-slate-800/80 rounded-xl border border-slate-700/60">
                    <strong class="text-white block mb-1">2. Perhitungan Biaya Invoice:</strong>
                    Formula otomatis: Total Suku Cadang + Biaya Flat Jasa Teknisi Rp 50.000.
                </div>
                <div class="p-3 bg-slate-800/80 rounded-xl border border-slate-700/60">
                    <strong class="text-white block mb-1">3. Approval Secondary Cause:</strong>
                    Pastikan pelanggan sudah menyetujui rekomendasi komponen tambahan via portal mereka.
                </div>
                <div class="p-3 bg-slate-800/80 rounded-xl border border-slate-700/60">
                    <strong class="text-white block mb-1">4. Read-Only Lock:</strong>
                    Status service yang sudah "Lunas" akan terkunci secara otomatis dari perubahan data.
                </div>
            </div>
        </div>

        <!-- Quick Summary Box -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
            <div>
                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Ringkasan Sistem</h4>
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Kategori Perangkat Support:</span>
                        <span class="font-bold text-slate-800">5 Jenis (HP, Laptop, PC, Monitor, Tablet)</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500">Jasa Teknisi Standard:</span>
                        <span class="font-bold text-red-600 font-mono">Rp 50.000</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-slate-500">Metode Pembayaran:</span>
                        <span class="font-bold text-slate-800">Transfer Bank / Manual Verification</span>
                    </div>
                </div>
            </div>
            
            <div class="pt-4 border-t border-slate-100">
                <a href="<?php echo e(route('admin.reservation.index')); ?>" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl transition text-center block shadow-xs">
                    Mulai Kelola Reservasi ➔
                </a>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abien/belajar/web/BengkelService_utuh/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>