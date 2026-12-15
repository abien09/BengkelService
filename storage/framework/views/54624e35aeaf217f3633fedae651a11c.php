<!-- Mengaktifkan Mode Gelap Full Page -->
<?php $__env->startSection('dark_theme', true); ?>

<?php $__env->startSection('content'); ?>
<div class="py-6 flex items-center justify-center">
    
    <!-- Card Utama Split-Screen -->
    <div class="w-full max-w-4xl bg-neutral-900 rounded-3xl border border-zinc-800 overflow-hidden shadow-2xl grid grid-cols-1 lg:grid-cols-12 min-h-[520px]">
        
        <!-- Sisi Kiri: Foto Studio dengan Overlay Gelap Transparan -->
        <div class="lg:col-span-5 relative min-h-[300px] lg:min-h-[520px] flex flex-col justify-between p-8 md:p-10 border-b lg:border-b-0 lg:border-r border-zinc-800">
            <!-- Foto Background Studio -->
            <img src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80" alt="Repair Studio" class="absolute inset-0 w-full h-full object-cover">
            
            <!-- Layer Overlay Gelap Transparan -->
            <div class="absolute inset-0 bg-neutral-950/80 bg-gradient-to-t from-neutral-950 via-neutral-950/70 to-neutral-950/50"></div>
            
            <!-- Teks Informasi Panel Kiri -->
            <div class="space-y-6 relative z-10">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-red-500">[ ACCESS PORTAL ]</span>
                </div>
                <div>
                    <span class="text-stone-400 text-xs font-mono block mb-1">01 / MASUK SISTEM</span>
                    <h2 class="text-3xl font-black leading-tight text-stone-100">Ada yang mau diperbaiki?</h2>
                </div>
                <p class="text-xs text-stone-300 leading-relaxed">
                    Masuk ke portal Anda untuk memantau linimasa pengerjaan teknisi, menyetujui komponen tambahan, dan melunasi tagihan secara transparan.
                </p>
            </div>

            <!-- Quote Bawah -->
            <div class="pt-8 border-t border-zinc-800/80 relative z-10 space-y-1">
                <div class="text-[10px] font-mono text-red-500 font-bold uppercase tracking-widest">PRINSIP STUDIO</div>
                <div class="text-xs font-medium text-stone-200 italic">"Diagnosis teliti. Keputusan tetap di tanganmu."</div>
            </div>
        </div>

        <!-- Sisi Kanan: Form Input Berwarna Putih -->
        <div class="lg:col-span-7 p-8 md:p-10 flex flex-col justify-between bg-white text-slate-900">
            <div class="space-y-6">
                <!-- Header Form -->
                <div>
                    <h1 class="text-2xl font-black text-slate-900">Selamat Datang Kembali</h1>
                    <p class="text-xs text-slate-500 mt-1">Masukkan alamat email dan kata sandi akun Anda untuk melanjutkan.</p>
                </div>

                <form action="<?php echo e(route('login')); ?>" method="POST" class="space-y-5">
                    <?php echo csrf_field(); ?>

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'mail','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'mail','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
                            <input type="email" name="email" id="email" placeholder="nama@email.com" required value="<?php echo e(old('email')); ?>" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:border-red-600 focus:ring-2 focus:ring-red-600/20 focus:outline-none transition">
                        </div>
                    </div>

                <!-- Field Password dengan Tombol Toggle Mata -->
                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-2">
                        Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan kata sandi Anda"
                            class="w-full pl-4 pr-11 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:border-red-500 transition">
                        
                        <button type="button" onclick="togglePasswordVisibility('password', 'eyeOpen', 'eyeClosed')" 
                                aria-label="Lihat atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-red-600 transition cursor-pointer">
                            <!-- Ikon Mata Terbuka (Tampilkan Password) -->
                            <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <!-- Ikon Mata Dicoret (Sembunyikan Password) -->
                            <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl shadow-md shadow-red-600/20 transition cursor-pointer flex items-center justify-center gap-2">
                            <span>Masuk ke Portal System</span>
                            <span>➔</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer Link -->
            <div class="pt-6 mt-6 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Belum memiliki akun pelanggan? 
                    <a href="<?php echo e(route('register')); ?>" class="text-red-600 font-bold hover:underline transition">Daftar sekarang di sini</a>
                </p>
            </div>
        </div>

    </div>
</div>

<script>
    function togglePasswordVisibility(inputId, eyeOpenId, eyeClosedId) {
        const input = document.getElementById(inputId);
        const eyeOpen = document.getElementById(eyeOpenId);
        const eyeClosed = document.getElementById(eyeClosedId);

        if (input.type === 'password') {
            input.type = 'text';
            eyeOpen.classList.add('hidden');
            eyeClosed.classList.remove('hidden');
        } else {
            input.type = 'password';
            eyeOpen.classList.remove('hidden');
            eyeClosed.classList.add('hidden');
        }
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/abien/belajar/web/BengkelService_utuh/resources/views/auth/login.blade.php ENDPATH**/ ?>