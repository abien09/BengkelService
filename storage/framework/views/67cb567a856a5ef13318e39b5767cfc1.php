<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto space-y-8">

    <!-- Header -->
    <div class="bg-white p-8 rounded-2xl border border-slate-200 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-red-600">[ MANAJEMEN PENGGUNA ]</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900">Kelola Akun Pengguna</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pantau seluruh akun terdaftar (Admin, Teknisi, Pelanggan) dan tambahkan staf operasional baru.</p>
        </div>

        <!-- Filter Role Tabs -->
        <div class="flex flex-wrap items-center gap-1.5 bg-slate-100 p-1.5 rounded-xl border border-slate-200 text-xs font-bold">
            <a href="<?php echo e(route('admin.user.index')); ?>" 
               class="px-3.5 py-2 rounded-lg transition <?php echo e(!$roleFilter ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-900'); ?>">
                Semua (<?php echo e($counts['all']); ?>)
            </a>
            <a href="<?php echo e(route('admin.user.index', ['role' => 'admin'])); ?>" 
               class="px-3.5 py-2 rounded-lg transition <?php echo e($roleFilter === 'admin' ? 'bg-red-600 text-white shadow-2xs' : 'text-slate-500 hover:text-slate-900'); ?>">
                Admin (<?php echo e($counts['admin']); ?>)
            </a>
            <a href="<?php echo e(route('admin.user.index', ['role' => 'teknisi'])); ?>" 
               class="px-3.5 py-2 rounded-lg transition <?php echo e($roleFilter === 'teknisi' ? 'bg-amber-600 text-white shadow-2xs' : 'text-slate-500 hover:text-slate-900'); ?>">
                Teknisi (<?php echo e($counts['teknisi']); ?>)
            </a>
            <a href="<?php echo e(route('admin.user.index', ['role' => 'pelanggan'])); ?>" 
               class="px-3.5 py-2 rounded-lg transition <?php echo e($roleFilter === 'pelanggan' ? 'bg-slate-800 text-white shadow-2xs' : 'text-slate-500 hover:text-slate-900'); ?>">
                Pelanggan (<?php echo e($counts['pelanggan']); ?>)
            </a>
        </div>
    </div>

    <!-- Grid Utama: Form Tambah Staf (Kiri) & Tabel Daftar User (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <!-- KIRI: Form Tambah Admin / Teknisi Baru -->
        <div class="bg-white p-6 sm:p-7 rounded-2xl border border-slate-200 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-4">
                <span class="text-[10px] font-mono font-bold text-red-600 uppercase tracking-wider block">REGISTRASI STAF INTERNAL</span>
                <h2 class="text-lg font-black text-slate-900 mt-0.5">Tambah Admin / Teknisi</h2>
                <p class="text-xs text-slate-500 mt-1">Akun pelanggan dibuat mandiri lewat halaman Register, sedangkan staf dibuat di sini.</p>
            </div>

            <form action="<?php echo e(route('admin.user.store')); ?>" method="POST" class="space-y-4">
                <?php echo csrf_field(); ?>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Peran / Role Akun <span class="text-red-500">*</span>
                    </label>
                    <select name="role" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-red-500">
                        <option value="teknisi" <?php echo e(old('role') == 'teknisi' ? 'selected' : ''); ?>>Teknisi (Eksekusi Servis)</option>
                        <option value="admin" <?php echo e(old('role') == 'admin' ? 'selected' : ''); ?>>Admin (Operasional & Kasir)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Contoh: Teknisi Dimas" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Alamat Email Login <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="nama@bengkel.com" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Konfirmasi Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi password" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-red-500">
                </div>

                <button type="submit" class="w-full py-3 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl shadow-md shadow-red-600/20 transition cursor-pointer">
                    + Simpan Akun Baru
                </button>
            </form>
        </div>

        <!-- KANAN: Tabel Daftar Seluruh User -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                <div>
                    <h2 class="text-base font-black text-slate-900">Daftar Akun Terdaftar</h2>
                    <p class="text-xs text-slate-500">Menampilkan <?php echo e($users->count()); ?> pengguna sesuai filter aktif.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-mono text-[10px] uppercase">
                            <th class="py-3.5 px-5 font-bold">Nama & Email</th>
                            <th class="py-3.5 px-4 font-bold text-center">Role</th>
                            <th class="py-3.5 px-4 font-bold">Terdaftar Sejak</th>
                            <th class="py-3.5 px-5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $badgeColor = match($user->role) {
                                    'admin'     => 'bg-red-100 text-red-700 border-red-200',
                                    'teknisi'   => 'bg-amber-100 text-amber-800 border-amber-200',
                                    default     => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            ?>
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-slate-900 flex items-center gap-2">
                                        <span><?php echo e($user->name); ?></span>
                                        <?php if(Auth::id() === $user->id): ?>
                                            <span class="px-1.5 py-0.5 bg-emerald-100 text-emerald-700 text-[9px] font-mono rounded">ANDA</span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="text-[11px] text-slate-500 font-mono"><?php echo e($user->email); ?></span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase border <?php echo e($badgeColor); ?>">
                                        <?php echo e($user->role); ?>

                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-slate-500">
                                    <?php echo e($user->created_at ? $user->created_at->format('d M Y') : '-'); ?>

                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    <?php if(Auth::id() !== $user->id): ?>
                                        <form action="<?php echo e(route('admin.user.destroy', $user->id)); ?>" method="POST" class="inline">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus akun <?php echo e($user->name); ?>?')" 
                                                    class="px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 rounded-lg text-[11px] font-bold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="text-[11px] text-slate-400 italic">Aktif</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400 italic">Belum ada data user pada kategori ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abien/belajar/web/BengkelService_utuh/resources/views/admin/user/index.blade.php ENDPATH**/ ?>