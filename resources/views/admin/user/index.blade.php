@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto space-y-6 sm:space-y-8">

    <!-- 1. KOTAK KELOLA PENGGUNA (Header & Filter) -->
    <div class="bg-white p-5 sm:p-8 rounded-2xl border border-slate-200 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-red-600">[ MANAJEMEN PENGGUNA ]</span>
            </div>
            <h1 class="text-xl sm:text-3xl font-black text-slate-900">Kelola Akun Pengguna</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pantau seluruh akun terdaftar (Admin, Teknisi, Pelanggan) dan tambahkan staf operasional baru.</p>
        </div>

        <!-- Filter Role Tabs -->
        <div class="w-full md:w-auto flex flex-wrap items-center gap-1.5 bg-slate-100 p-1.5 rounded-xl border border-slate-200 text-xs font-bold">
            <a href="{{ route('admin.user.index') }}" 
               class="px-3 py-2 rounded-lg transition {{ !$roleFilter ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-900' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.user.index', ['role' => 'admin']) }}" 
               class="px-3 py-2 rounded-lg transition {{ $roleFilter === 'admin' ? 'bg-red-600 text-white shadow-2xs' : 'text-slate-500 hover:text-slate-900' }}">
                Admin ({{ $counts['admin'] }})
            </a>
            <a href="{{ route('admin.user.index', ['role' => 'teknisi']) }}" 
               class="px-3 py-2 rounded-lg transition {{ $roleFilter === 'teknisi' ? 'bg-amber-600 text-white shadow-2xs' : 'text-slate-500 hover:text-slate-900' }}">
                Teknisi ({{ $counts['teknisi'] }})
            </a>
            <a href="{{ route('admin.user.index', ['role' => 'pelanggan']) }}" 
               class="px-3 py-2 rounded-lg transition {{ $roleFilter === 'pelanggan' ? 'bg-slate-800 text-white shadow-2xs' : 'text-slate-500 hover:text-slate-900' }}">
                Pelanggan ({{ $counts['pelanggan'] }})
            </a>
        </div>
    </div>

    <!-- Grid Utama:
         Di HP (< lg): Daftar Akun Terdaftar muncul dulu (order-1), lalu Form Tambah Admin/Teknisi (order-2).
         Di Desktop (lg:): Form di kiri (lg:order-1), Daftar Akun di kanan (lg:order-2). -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <!-- 3 (di HP) / KIRI (di Laptop): Form Tambah Admin / Teknisi Baru -->
        <div class="order-2 lg:order-1 bg-white p-5 sm:p-7 rounded-2xl border border-slate-200 shadow-xs space-y-5">
            <div class="border-b border-slate-100 pb-4">
                <span class="text-[10px] font-mono font-bold text-red-600 uppercase tracking-wider block">REGISTRASI STAF INTERNAL</span>
                <h2 class="text-lg font-black text-slate-900 mt-0.5">Tambah Admin / Teknisi</h2>
                <p class="text-xs text-slate-500 mt-1">Akun pelanggan dibuat mandiri lewat halaman Register, sedangkan staf dibuat di sini.</p>
            </div>

            <form action="{{ route('admin.user.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Peran / Role Akun <span class="text-red-500">*</span>
                    </label>
                    <select name="role" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-red-500">
                        <option value="teknisi" {{ old('role') == 'teknisi' ? 'selected' : '' }}>Teknisi (Eksekusi Servis)</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin (Operasional & Kasir)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Teknisi Dimas" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">
                        Alamat Email Login <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@bengkel.com" 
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

        <!-- 2 (di HP) / KANAN (di Laptop): Daftar Seluruh User -->
        <div class="order-1 lg:order-2 lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex justify-between items-center">
                <div>
                    <h2 class="text-base font-black text-slate-900">Daftar Akun Terdaftar</h2>
                    <p class="text-xs text-slate-500">Menampilkan {{ $users->count() }} pengguna sesuai filter aktif.</p>
                </div>
            </div>

            <!-- TAMPILAN KARTU MOBILE (< 768px) -->
            <div class="md:hidden divide-y divide-slate-100">
                @forelse($users as $user)
                    @php
                        $badgeColor = match($user->role) {
                            'admin'     => 'bg-red-100 text-red-700 border-red-200',
                            'teknisi'   => 'bg-amber-100 text-amber-800 border-amber-200',
                            default     => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <div class="p-4 space-y-2.5">
                        <div class="flex justify-between items-start gap-2">
                            <div class="min-w-0">
                                <div class="font-bold text-sm text-slate-900 flex items-center gap-1.5 flex-wrap">
                                    <span class="truncate">{{ $user->name }}</span>
                                    @if(Auth::id() === $user->id)
                                        <span class="px-1.5 py-0.5 bg-emerald-100 text-emerald-700 text-[9px] font-mono rounded">ANDA</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500 font-mono truncate mt-0.5">{{ $user->email }}</div>
                            </div>
                            <span class="shrink-0 px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase border {{ $badgeColor }}">
                                {{ $user->role }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center pt-1 text-xs">
                            <span class="font-mono text-[11px] text-slate-400">
                                Terdaftar: {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                            </span>
                            @if(Auth::id() !== $user->id)
                                <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')" 
                                            class="px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 rounded-lg text-[11px] font-bold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <span class="text-[11px] text-slate-400 italic">Aktif</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 px-4 text-center text-xs text-slate-400 italic">Belum ada data user pada kategori ini.</div>
                @endforelse
            </div>

            <!-- TAMPILAN TABEL DESKTOP (>= 768px) -->
            <div class="hidden md:block overflow-x-auto">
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
                        @forelse($users as $user)
                            @php
                                $badgeColor = match($user->role) {
                                    'admin'     => 'bg-red-100 text-red-700 border-red-200',
                                    'teknisi'   => 'bg-amber-100 text-amber-800 border-amber-200',
                                    default     => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5">
                                    <div class="font-bold text-slate-900 flex items-center gap-2">
                                        <span>{{ $user->name }}</span>
                                        @if(Auth::id() === $user->id)
                                            <span class="px-1.5 py-0.5 bg-emerald-100 text-emerald-700 text-[9px] font-mono rounded">ANDA</span>
                                        @endif
                                    </div>
                                    <span class="text-[11px] text-slate-500 font-mono">{{ $user->email }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-mono font-bold uppercase border {{ $badgeColor }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-[11px] text-slate-500">
                                    {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                </td>
                                <td class="py-3.5 px-5 text-right">
                                    @if(Auth::id() !== $user->id)
                                        <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')" 
                                                    class="px-3 py-1.5 bg-red-50 hover:bg-red-600 text-red-600 hover:text-white border border-red-200 rounded-lg text-[11px] font-bold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Aktif</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400 italic">Belum ada data user pada kategori ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection