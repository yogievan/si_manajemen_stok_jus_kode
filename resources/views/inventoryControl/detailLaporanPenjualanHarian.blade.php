@extends('layout.dashboard')
@section('web_title', 'Inventory Control Laporan Penjualan Kasir')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Detail Laporan Penjualan Harian')

@section('content')
@php
    $detailMap = collect($laporanPenjualanHarian->details ?? [])->pluck('jumlah_terjual', 'id_menu');
    $totalKeseluruhan = collect($laporanPenjualanHarian->details ?? [])->sum('jumlah_terjual');
@endphp

<div>
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <a href="{{ route('inventoryControl.laporanPenjualanHarian') }}" class="group inline-flex items-center gap-2 text-gray-400 hover:text-red-600 transition">
            <i class="fas fa-arrow-left group-hover:text-red-600"></i>
            <span class="group-hover:text-red-600 text-xl font-bold">
                Kembali ke Halaman Laporan Penjualan Harian
            </span>
        </a>
    </div>
    <div class="mb-6">
        <div class="border border-gray-200 rounded-lg p-4 bg-white shadow-sm">
            <p class="text-xs font-semibold uppercase text-gray-400">Tanggal Laporan Transaksi Penjualan</p>
            <p class="mt-1 text-lg font-bold text-[#565725]">
                {{ \Carbon\Carbon::parse($laporanPenjualanHarian->tgl_laporan_penjualan)->translatedFormat('d F Y') }}
            </p>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse ($menuPerKategori as $kategori => $items)
            @php
                $subtotalKategori = $items->sum(fn ($item) => (int) $detailMap->get($item->id, 0));
            @endphp
            <div class="border border-gray-200 rounded-lg p-4 space-y-3 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b pb-2">
                    <p class="uppercase font-bold text-[#565725]">
                        {{ $kategori }}
                    </p>
                    <span class="text-xs font-semibold bg-[#565725]/10 text-[#565725] px-2.5 py-1 rounded-full">
                        Total: {{ number_format($subtotalKategori, 0, ',', '.') }}
                    </span>
                </div>

                <div class="space-y-2">
                    @foreach ($items as $item)
                        @php
                            $qty = (int) $detailMap->get($item->id, 0);
                        @endphp
                        <div class="flex items-center justify-between gap-3 py-1">
                            <span class="font-medium {{ $qty > 0 ? 'text-gray-800' : 'text-gray-400' }}">
                                {{ $item->nama_menu }}
                            </span>
                            <span class="px-3 py-1 rounded-md text-sm font-semibold {{ $qty > 0 ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-gray-50 text-gray-400 border border-gray-200' }}">
                                {{ $qty }}
                            </span>
                        </div>
                        @if (! $loop->last)
                            <hr class="border-gray-100">
                        @endif
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400">Belum ada data menu tersedia.</p>
        @endforelse
    </div>
</div>
@endsection
