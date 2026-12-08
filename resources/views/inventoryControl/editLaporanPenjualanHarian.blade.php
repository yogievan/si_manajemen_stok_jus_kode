@extends('layout.dashboard')
@section('web_title', 'Inventory Control Laporan Penjualan Kasir')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Edit Laporan Penjualan Harian')

@section('content')
@php
    $inputIndex = 0;
    $detailMap = collect($laporanPenjualanHarian->details ?? [])->pluck('jumlah_terjual', 'id_menu');
    $groupedMenu = collect($menuPerKategori ?? []);

    $gabunganLabels = [
        'yogurt series',
        'yogurth series',
        'pro jus',
        'super jus',
        'es',
        'milk shake',
        'wedang uwuh',
    ];

    $addonsLabels = [
        'add-ons',
        'add ons',
        'addons',
    ];

    $buahKeywords = [
        'alpukat',
        'mangga',
        'berry',
        'stroberi',
        'strawberry',
        'melon',
        'naga',
        'sirsak',
        'jambu',
        'pisang',
        'wortel',
        'tomat',
        'nanas',
        'markisa',
        'jeruk',
        'buah',
    ];

    $menuGabungan = collect();
    $menuAddonsBuah = collect();
    $menuAddonsMakanan = collect();
    $sisaKategori = collect();

    foreach ($groupedMenu as $namaKategori => $items) {
        $key = mb_strtolower(trim((string) $namaKategori));
        $itemsCol = collect($items);

        if (in_array($key, $gabunganLabels, true)) {
            $menuGabungan = $menuGabungan->concat($itemsCol);
        } elseif (in_array($key, $addonsLabels, true)) {
            foreach ($itemsCol as $menuItem) {
                $namaLower = mb_strtolower((string) data_get($menuItem, 'nama_menu', ''));
                $isBuah = false;

                foreach ($buahKeywords as $kw) {
                    if (mb_strpos($namaLower, $kw) !== false) {
                        $isBuah = true;
                        break;
                    }
                }

                if ($isBuah) {
                    $menuAddonsBuah->push($menuItem);
                } else {
                    $menuAddonsMakanan->push($menuItem);
                }
            }
        } else {
            $sisaKategori->put($namaKategori, $itemsCol);
        }
    }

    $judulGabungan = 'Yogurt Series, Pro Jus, Super Jus, Es, Milk Shake & Wedang Uwuh';
    if ($menuGabungan->isNotEmpty()) {
        $sisaKategori->put($judulGabungan, $menuGabungan);
    }

    if ($menuAddonsBuah->isNotEmpty()) {
        $sisaKategori->put('Add-Ons Buah', $menuAddonsBuah);
    }

    if ($menuAddonsMakanan->isNotEmpty()) {
        $sisaKategori->put('Add-Ons Makanan', $menuAddonsMakanan);
    }
@endphp

<div>
    <div class="mb-6">
        <a href="{{ route('inventoryControl.laporanPenjualanHarian') }}" class="group inline-flex items-center gap-2 text-gray-400 hover:text-red-600 transition">
            <i class="fas fa-arrow-left group-hover:text-red-600"></i>
            <span class="group-hover:text-red-600 text-xl font-bold">
                Kembali ke Halaman Laporan Penjualan Harian
            </span>
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('inventoryControl.laporanPenjualanHarian.update', $laporanPenjualanHarian->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        <div class="text-[#565725]">
            <label for="date" class="block pb-2 font-semibold">
                Tanggal Laporan Transaksi Penjualan
            </label>
            <div class="relative max-w-sm">
                <input
                    autocomplete="off"
                    id="date"
                    name="tgl_laporan_penjualan"
                    type="text"
                    value="{{ old('tgl_laporan_penjualan', \Carbon\Carbon::parse($laporanPenjualanHarian->tgl_laporan_penjualan)->format('d-m-Y')) }}"
                    placeholder="Pilih tanggal"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 text-gray-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                    required
                >
                <svg class="w-5 h-5 absolute right-3 top-2.5 text-gray-400 pointer-events-none"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7H4v11a2 2 0 002 2z" />
                </svg>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse ($sisaKategori as $kategori => $items)
                <div class="border border-gray-200 rounded-lg p-4 space-y-3 bg-white shadow-sm">
                    <p class="uppercase font-bold text-[#565725] border-b pb-2">
                        {{ $kategori }}
                    </p>

                    @foreach ($items as $item)
                        @php
                            $currentIndex = $inputIndex++;
                            $nilaiAwal = $detailMap->get($item->id, 0);
                        @endphp
                        <div class="flex items-center justify-between gap-3 py-1">
                            <label for="menu_{{ $item->id }}" class="flex-1 font-medium text-gray-700">
                                {{ $item->nama_menu }}
                            </label>
                            <input type="hidden" name="id_menu[]" value="{{ $item->id }}">
                            <input
                                type="number"
                                id="menu_{{ $item->id }}"
                                name="jumlah_terjual[]"
                                min="0"
                                value="{{ old('jumlah_terjual.' . $currentIndex, $nilaiAwal) }}"
                                class="w-50 border border-gray-300 rounded-md px-3 py-2 text-gray-800 shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm"
                            >
                        </div>
                        @if (! $loop->last)
                            <hr class="border-gray-100">
                        @endif
                    @endforeach
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada data menu tersedia.</p>
            @endforelse
        </div>

        <div>
            <button type="submit" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg transition">
                Perbarui Laporan Penjualan Harian
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const dateInput = document.getElementById('date');
        if (dateInput && typeof flatpickr !== 'undefined') {
            flatpickr(dateInput, {
                dateFormat: 'd-m-Y',
                defaultDate: dateInput.value || null,
                allowInput: true
            });
        }
    });
</script>
@endpush
