<?php $__env->startSection('content'); ?>
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-red-600">[ VERIFIKASI KEUANGAN ]</span>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Verifikasi Pembayaran</h1>
            <p class="text-xs text-slate-500 mt-0.5">Validasi bukti transfer pelanggan dan ubah status invoice menjadi lunas.</p>
        </div>
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-xs font-semibold text-slate-500 hover:text-red-600 transition flex items-center gap-1">
            <span>←</span>
            <span>Dashboard Admin</span>
        </a>
    </div>

    <!-- Payments Table -->
    <?php if(isset($payments) && count($payments) > 0): ?>
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs font-bold uppercase tracking-wider">
                            <th class="p-4">Tiket / Service</th>
                            <th class="p-4">Nominal Tagihan</th>
                            <th class="p-4">Metode Bayar</th>
                            <th class="p-4">Bukti Transfer</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        <?php $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 font-mono text-xs font-bold text-slate-900">
                                <?php echo e($p->invoice->service->reservation->tiket ?? '#TKT-UNKNOWN'); ?>

                            </td>
                            <td class="p-4 font-mono font-bold text-slate-900">
                                Rp <?php echo e(number_format($p->nominal_bayar ?? 0, 0, ',', '.')); ?>

                            </td>
                            <td class="p-4">
                                <span class="inline-block px-2.5 py-1 bg-slate-100 text-slate-700 text-[11px] font-semibold rounded-lg font-mono">
                                    <?php echo e($p->metode_pembayaran ?? 'Transfer Bank'); ?>

                                </span>
                            </td>
                            <td class="p-4">
                                <?php if(isset($p->bukti_transfer)): ?>
                                    <a href="<?php echo e(asset('storage/' . $p->bukti_transfer)); ?>" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 text-xs font-bold rounded-lg border border-red-200 transition">
                                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'image','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'image','class' => 'h-4 w-4']); ?>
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
                                        <span>Lihat Bukti</span>
                                    </a>
                                <?php else: ?>
                                    <span class="text-xs text-slate-400 italic">Tanpa Bukti</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4">
                                <?php if(($p->status_pembayaran ?? '') == 'Menunggu Verifikasi'): ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 text-amber-700 text-[11px] font-bold rounded-full border border-amber-200 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Menunggu Verifikasi
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 text-[11px] font-bold rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Lunas / Verified
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 text-center">
                                <?php if(($p->status_pembayaran ?? '') == 'Menunggu Verifikasi'): ?>
                                    <form action="<?php echo e(route('admin.payment.verify', $p->id)); ?>" method="POST" class="inline-block">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin memverifikasi pembayaran ini sebagai LUNAS?')" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-lg transition cursor-pointer shadow-xs">
                                            ✓ Verifikasi Lunas
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <div class="flex items-center justify-center gap-2">
                                        <span class="text-xs text-slate-400 font-mono font-semibold">✓ Selesai</span>
                                        <?php if(isset($p->invoice)): ?>
                                            <a href="<?php echo e(route('admin.invoice.print', $p->invoice->id)); ?>" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 bg-neutral-50 text-neutral-900 text-[11px] font-bold rounded-full border border-neutral-500">
                                                <span>Cetak Struk</span>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <!-- Empty State -->
        <div class="bg-white p-12 text-center rounded-2xl border border-slate-200 space-y-4">
            <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center text-3xl mx-auto">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'card','class' => 'h-8 w-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'card','class' => 'h-8 w-8']); ?>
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
            <h3 class="text-base font-bold text-slate-800">Belum Ada Transaksi Pembayaran</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                Belum ada konfirmasi pembayaran transfer dari pelanggan yang perlu diverifikasi saat ini.
            </p>
        </div>
    <?php endif; ?>

    <div class="pt-2">
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-xs font-semibold text-slate-500 hover:text-red-600 transition flex items-center gap-1 w-fit">
            <span>←</span>
            <span>Kembali ke Dashboard Admin</span>
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abien/belajar/web/BengkelService_utuh/resources/views/admin/payment/index.blade.php ENDPATH**/ ?>