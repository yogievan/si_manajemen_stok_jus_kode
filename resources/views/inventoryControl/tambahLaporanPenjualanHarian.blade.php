@extends('layout.dashboard')
@section('web_title', 'Inventory Control Laporan Penjualan Kasir')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Tambah Laporan Penjualan Harian')
@section('content')
<div>
    <div class="mb-6">
        <a href="{{ route('inventoryControl.laporanPenjualanHarian') }}" class="group inline-flex items-center gap-2 text-gray-400 hover:text-red-600 transition">
            <i class="fas fa-arrow-left group-hover:text-red-600"></i>
            <span class="group-hover:text-red-600 text-xl font-bold">
                Kembali ke Halaman Laporan Penjualan Harian
            </span>
        </a>
    </div>

    <div>
        <form action="#" method="POST">
            @csrf
            <div class="text-[#565725] my-4">
                <div class="pb-2 font-semibold"> Tanggal Laporan Transaksi Penjualan</div>
                <div class="relative max-w-sm">
                <input autocomplete="off" value="" id="date" name="tgl_laporan_penjualan" type="text" placeholder="Pilih tanggal"  class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                required>

                <svg class="w-5 h-5 absolute right-3 top-2.5 text-gray-400"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7H4v11a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>
        </form>
    </div>
</div>
@endsection
