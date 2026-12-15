@extends('layouts.app')

@section('content')
<div class="w-full min-w-0 max-w-6xl mx-auto space-y-6">
    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div class="min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <span class="w-1.5 h-1.5 rounded-full bg-red-600 shrink-0"></span>
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-red-600">[ INVENTORI BENGKEL ]</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900">Kelola Stok Inventori Part</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar suku cadang, ketersediaan unit, harga satuan, dan pemantauan stok kritis.</p>
        </div>
        <a href="{{ route('admin.inventory.create') }}" class="w-full sm:w-auto justify-center shrink-0 px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl shadow-sm transition flex items-center gap-2">
            <span class="text-base leading-none">+</span>
            <span>Tambah Part Baru</span>
        </a>
    </div>

    @if(isset($inventories) && $inventories->count() > 0)
        <!-- TAMPILAN KARTU MOBILE (< 768px) -->
        <div class="block md:hidden space-y-3 w-full min-w-0">
            @foreach($inventories as $inv)
                <div class="w-full min-w-0 bg-white rounded-2xl border border-slate-200 p-4 shadow-xs space-y-3">
                    <div class="flex justify-between items-start gap-2.5">
                        <div class="flex items-start gap-2.5 min-w-0 flex-1">
                            <div class="w-9 h-9 shrink-0 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center mt-0.5">
                                <x-icon name="puzzle" class="h-5 w-5" />
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="text-sm font-bold text-slate-900 break-words leading-snug">{{ $inv->nama_part }}</div>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-700 text-[10px] font-semibold rounded uppercase font-mono">
                                        {{ $inv->device_type ?? 'Umum' }}
                                    </span>
                                    <span class="text-slate-500 text-xs break-words">{{ $inv->jenis }}</span>
                                </div>
                            </div>
                        </div>

                        @if($inv->stok <= 2)
                            <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 bg-red-50 text-red-700 text-[10px] font-bold rounded-full border border-red-200 animate-pulse">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                Kritis
                            </span>
                        @else
                            <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded-full border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Tersedia
                            </span>
                        @endif
                    </div>

                    <div class="pt-2.5 border-t border-slate-100 flex justify-between items-center gap-2 text-xs">
                        <div>
                            <span class="text-slate-400">Stok: </span>
                            <strong class="font-mono text-slate-900">{{ $inv->stok }} unit</strong>
                        </div>
                        <div class="font-mono font-bold text-slate-900">
                            Rp {{ number_format($inv->harga_satuan, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- TAMPILAN TABEL DESKTOP (>= 768px) -->
        <div class="hidden md:block bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 text-xs font-bold uppercase tracking-wider">
                            <th class="p-4">Nama Part / Component</th>
                            <th class="p-4">Peruntukan & Kategori</th>
                            <th class="p-4">Stok Tersedia</th>
                            <th class="p-4">Harga Satuan</th>
                            <th class="p-4 text-center">Status Ketersediaan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @foreach($inventories as $inv)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 font-bold text-slate-900">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center text-sm font-mono">
                                        <x-icon name="puzzle" class="h-5 w-5" />
                                    </div>
                                    <span>{{ $inv->nama_part }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="inline-block px-2.5 py-0.5 bg-slate-100 text-slate-700 text-[11px] font-semibold rounded-md uppercase font-mono mr-1">
                                    {{ $inv->device_type ?? 'Umum' }}
                                </span>
                                <span class="text-slate-500 text-xs">{{ $inv->jenis }}</span>
                            </td>
                            <td class="p-4 font-mono font-bold text-slate-900">
                                {{ $inv->stok }} <span class="text-xs font-normal text-slate-400">unit</span>
                            </td>
                            <td class="p-4 font-mono font-semibold text-slate-800">
                                Rp {{ number_format($inv->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="p-4 text-center">
                                @if($inv->stok <= 2)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-50 text-red-700 text-[11px] font-bold rounded-full border border-red-200 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                        Stok Kritis (≤ 2)
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 text-[11px] font-bold rounded-full border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="bg-white p-8 sm:p-12 text-center rounded-2xl border border-slate-200 space-y-4">
            <div class="w-16 h-16 bg-slate-50 text-slate-400 rounded-full flex items-center justify-center text-3xl mx-auto">
                <x-icon name="box" class="h-8 w-8" />
            </div>
            <h3 class="text-base font-bold text-slate-800">Inventori Masih Kosong</h3>
            <p class="text-xs text-slate-500 max-w-sm mx-auto">
                Belum ada data suku cadang / sparepart yang didaftarkan ke sistem. Tambahkan part awal untuk memulai operasional bengkel.
            </p>
            <div>
                <a href="{{ route('admin.inventory.create') }}" class="inline-block px-5 py-2.5 bg-red-600 text-white text-xs font-bold rounded-xl hover:bg-red-700 transition shadow-xs">
                    + Tambah Part Baru
                </a>
            </div>
        </div>
    @endif

    <div class="pt-2">
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-slate-500 hover:text-red-600 transition flex items-center gap-1 w-fit">
            <span>←</span>
            <span>Kembali ke Dashboard Admin</span>
        </a>
    </div>
</div>
@endsection