@extends('layout.dashboard')
@section('web_title', 'Inventory Control Dashboard')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Dashboard')
@section('content')
    <div class="flex flex-col gap-4 mb-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-white rounded-[15px] border min-h-15 p-4">
                <div class="text-[#565725] font-bold text-[18px] mb-2">Total Bahan Baku</div>
                <div class="text-[#565725] font-semibold text-[24px]"><b>{{ $totalProduk }}</b> Items</div>
            </div>
            <div class="bg-white rounded-[15px] border min-h-15 p-4">
                <div class="text-[#565725] font-bold text-[18px] mb-2">Total Menu</div>
                <div class="text-[#565725] font-semibold text-[24px]"><b>{{ $totalMenu }}</b> Produk</div>
            </div>
            <div class="bg-white rounded-[15px] border min-h-15 p-4">
                <div class="text-[#565725] font-bold text-[18px] mb-2">Tanggal Akses</div>
                <div class="text-[#565725] font-semibold text-[24px]">{{ $tglDashboard }}</div>
            </div>
        </div>
    </div>

    <div class="mb-10">
        <div class="text-[#565725] font-bold text-[18px] mb-2">TABEL PERMINTAAN BAHAN BAKU (BELUM DIVALIDASI)</div>
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs border border-gray-300">
            <table class="w-full text-[#565725]">
                <thead class="bg-[#565725] text-white">
                    <tr>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[50px] border border-default">
                            No
                        </th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[140px] border border-default">
                            Tanggal Permintaan
                        </th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[140px] border border-default">
                            Waktu Permintaan
                        </th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[320px] border border-default">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @if ($permintaanBahanBaku->count() > 0)
                        @foreach ($permintaanBahanBaku as $no => $item)
                            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default text-[12px]">
                                <th scope="row" class="px-3 py-2 font-medium text-heading whitespace-nowrap w-[50px] text-center">
                                    {{ $permintaanBahanBaku->firstItem() + $loop->index }}
                                </th>
                                <td class="px-3 py-2 text-center border border-default w-[140px]">
                                    {{ \Carbon\Carbon::parse($item->tgl_request)->translatedFormat('d F Y') }}
                                </td>
                                <td class="px-3 py-2 text-center border border-default w-[140px]">
                                    {{ \Carbon\Carbon::parse($item->tgl_request)->translatedFormat('\P\u\k\u\l H:i:s') }} WIB
                                </td>
                                <td class="px-3 py-2 border border-default w-[320px]">
                                    <div class="grid grid-cols-2 gap-2">
                                        <a href="{{ route('inventoryControl.laporanPermintaanBahanBaku.detail', $item->id) }}" class="w-full">
                                            <button type="button" class="bg-gray-600 hover:bg-gray-800 px-3 py-2 rounded-md text-white w-full whitespace-nowrap flex items-center justify-center gap-1.5">
                                                <i class="fas fa-file-alt text-[14px]"></i>
                                                <span>Detail</span>
                                            </button>
                                        </a>

                                        <a href="{{ route('inventoryControl.laporanPermintaanBahanBaku.validasi', $item->id) }}" class="w-full">
                                            <button type="button" class="bg-green-600 hover:bg-green-800 px-3 py-2 rounded-md text-white w-full whitespace-nowrap flex items-center justify-center gap-1.5">
                                                <i class="fas fa-tasks text-[14px]"></i>
                                                <span>Validasi Lap. Permintaan</span>
                                            </button>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="border">
                            <td colspan="4" class="text-center p-2">No Record Data</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $permintaanBahanBaku->links() }}
        </div>
    </div>

    <div class="mb-10">
        <div class="text-[#565725] font-bold text-[18px] mb-2">TABEL KEDATANGAN BAHAN BAKU (BELUM DIVALIDASI)</div>
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs border border-gray-300">
            <table class="w-full text-[#565725]">
                <thead class="bg-[#565725] text-white">
                    <tr>
                        <th class="px-3 py-2 font-semibold text-center w-[30px] border border-default">No</th>
                        <th class="px-3 py-2 font-semibold text-center w-[200px] border border-default">Waktu Pembuatan Laporan Kedatangan</th>
                        <th class="px-3 py-2 font-semibold text-center w-[250px] border border-default">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kedatanganBahanBaku as $item)
                        <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default text-[12px]">
                            <td class="px-3 py-2 font-medium text-center">
                                {{ $kedatanganBahanBaku->firstItem() + $loop->index }}
                            </td>
                            <td class="px-3 py-2 text-center border border-default">
                                {{ $item->created_at?->translatedFormat('l, d F Y \P\u\k\u\l H:i:s \W\I\B') ?? '-' }}
                            </td>
                            <td class="px-3 py-2 text-center border border-default">
                                <div class="flex gap-2 justify-center">
                                    <a href="{{ route('inventoryControl.laporanKedatanganBahanBaku.detail', $item->id) }}"
                                    class="bg-gray-600 hover:bg-gray-800 p-2 rounded-md text-white">
                                        <i class="fas fa-file-alt text-[16px]"></i> Detail
                                    </a>
                                    <a href="{{ route('inventoryControl.laporanKedatanganBahanBaku.validasi', $item->id) }}" class="flex-1 bg-green-600 hover:bg-green-800 p-2 rounded-md text-white">
                                        <i class="fas fa-tasks text-[16px]"></i> Validasi Laporan Kedatangan
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-3">No Record Data</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $kedatanganBahanBaku->links() }}
        </div>
    </div>

    @php
        $chartItems = $laporanPenjualanHarian->getCollection()->take(7)->values();
        $chartLabels = $chartItems->map(function ($row) {
            return \Carbon\Carbon::parse($row->tgl_laporan_penjualan)->translatedFormat('d M Y');
        })->values();

        $chartDatasets = $kategoriMenu->values()->map(function ($kat, $idx) use ($chartItems) {
            $palette = [
                '#565725', '#16a34a', '#2563eb', '#d97706', '#dc2626',
                '#7c3aed', '#0891b2', '#db2777', '#4b5563', '#65a30d',
            ];
            $color = $palette[$idx % count($palette)];

            $dataPoints = $chartItems->map(function ($row) use ($kat) {
                return collect($row->details ?? [])
                    ->filter(fn ($d) => $d->menu?->id_kategori == $kat->id)
                    ->sum('jumlah_terjual');
            })->values();

            return [
                'label' => $kat->nama_kategori,
                'data' => $dataPoints,
                'borderColor' => $color,
                'backgroundColor' => $color . '33',
                'tension' => 0.3,
                'fill' => false,
            ];
        })->values();
    @endphp

    <div class="bg-white rounded-[15px] border min-h-15 p-4 mb-10">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
            <div>
                <div class="text-[#565725] font-bold text-[18px]">GRAFIK LAPORAN PENJUALAN HARIAN</div>
                <div class="text-xs text-gray-500">
                    Menampilkan maksimal 7 data per halaman
                    @if ($laporanPenjualanHarian->total() > 0)
                        (Halaman {{ $laporanPenjualanHarian->currentPage() }} dari {{ $laporanPenjualanHarian->lastPage() }})
                    @endif
                </div>
            </div>
            @if ($laporanPenjualanHarian->hasPages())
                <div class="flex items-center gap-2">
                    @if ($laporanPenjualanHarian->onFirstPage())
                        <span class="px-3 py-1.5 text-xs rounded-md border bg-gray-100 text-gray-400 cursor-not-allowed">
                            &laquo; Sebelumnya
                        </span>
                    @else
                        <a href="{{ $laporanPenjualanHarian->previousPageUrl() }}"
                           class="px-3 py-1.5 text-xs rounded-md border border-[#565725] text-[#565725] hover:bg-[#565725] hover:text-white transition">
                            &laquo; Sebelumnya
                        </a>
                    @endif

                    @if ($laporanPenjualanHarian->hasMorePages())
                        <a href="{{ $laporanPenjualanHarian->nextPageUrl() }}"
                           class="px-3 py-1.5 text-xs rounded-md border border-[#565725] text-[#565725] hover:bg-[#565725] hover:text-white transition">
                            Berikutnya &raquo;
                        </a>
                    @else
                        <span class="px-3 py-1.5 text-xs rounded-md border bg-gray-100 text-gray-400 cursor-not-allowed">
                            Berikutnya &raquo;
                        </span>
                    @endif
                </div>
            @endif
        </div>

        @if ($chartItems->count() > 0)
            <div class="relative w-full h-[340px]">
                <canvas id="grafikPenjualanHarian"></canvas>
            </div>
        @else
            <div class="text-center py-10 text-gray-500 border border-dashed rounded-lg">
                No Record Data untuk ditampilkan pada grafik.
            </div>
        @endif
    </div>

    <div class="bg-white rounded-[15px] border min-h-15 p-4 mb-10">
        <div class="text-[#565725] font-bold text-[18px] mb-4">LAPORAN PENJUALAN HARIAN</div>
        <div class="mb-4">
            <a href="{{ route('inventoryControl.laporanPenjualanHarian.tambah') }}">
                <button type="button" class="bg-green-600 hover:bg-green-800 p-2 rounded-md text-white">
                    <i class="fas fa-plus-circle text-[16px]"></i> Tambah Laporan Penjualan Harian
                </button>
            </a>
        </div>

        <div class="relative max-h-screen overflow-x-auto overflow-y-auto custom-scrollbar bg-neutral-primary-soft shadow-xs border border-gray-300">
            <table class="w-full text-sm text-left text-[#565725]">
                <thead class="bg-[#565725] text-white">
                    <tr>
                        <th scope="col" rowspan="2" class="px-3 py-2 text-center border border-gray-300">
                            No
                        </th>
                        <th scope="col" rowspan="2" class="px-3 py-2 text-center border border-gray-300">
                            Tanggal Laporan Penjualan
                        </th>
                        <th scope="col" colspan="{{ $kategoriMenu->count() }}" class="px-4 py-2 text-center border border-gray-300">
                            Jumlah Penjualan
                        </th>
                        <th scope="col" rowspan="2" class="px-3 py-2 text-center border border-gray-300">
                            Aksi
                        </th>
                    </tr>
                    <tr>
                        @foreach ($kategoriMenu as $katMenu)
                            <th scope="col" class="px-3 py-2 text-center border border-gray-300">{{ $katMenu->nama_kategori }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @if ($laporanPenjualanHarian->count() > 0)
                        @foreach ($laporanPenjualanHarian as $no => $item)
                            @php
                                $totalPerKategori = collect($item->details ?? [])
                                    ->groupBy(fn ($detail) => $detail->menu?->id_kategori)
                                    ->map(fn ($group) => $group->sum('jumlah_terjual'));
                            @endphp
                            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default text-[12px]">
                                <th scope="row" class="px-2 py-2 font-medium text-heading whitespace-nowrap text-center border border-gray-200">
                                    {{ $laporanPenjualanHarian->firstItem() + $loop->index }}
                                </th>

                                <td class="px-3 py-2 text-center whitespace-nowrap border border-gray-200">
                                    {{ \Carbon\Carbon::parse($item->tgl_laporan_penjualan)->format('d F Y') }}
                                </td>

                                @foreach ($kategoriMenu as $katMenu)
                                    <td class="px-3 py-2 text-center whitespace-nowrap border border-gray-200">
                                        {{ $totalPerKategori->get($katMenu->id, 0) }}
                                    </td>
                                @endforeach

                                <td class="px-3 py-2 text-center whitespace-nowrap border border-gray-200">
                                    <div class="flex justify-center gap-2">
                                        <a href="{{ route('inventoryControl.laporanPenjualanHarian.detail', $item->id) }}">
                                            <button class="bg-gray-600 hover:bg-gray-800 p-2 rounded-md text-white">
                                                <i class="fas fa-file-alt text-[16px]"></i> Detail
                                            </button>
                                        </a>

                                        <a href="{{ route('inventoryControl.laporanPenjualanHarian.edit', $item->id) }}" class="flex-auto">
                                            <button class="bg-blue-600 hover:bg-blue-800 p-2 rounded-md text-white w-full">
                                                <i class="fas fa-edit text-[16px]"></i> Edit
                                            </button>
                                        </a>

                                        <a href="{{ route('inventoryControl.laporanPenjualanHarian.hapus', $item->id) }}" data-confirm-delete="true">
                                            <button class="bg-red-600 hover:bg-red-800 p-2 rounded-md text-white " window="Hapus Laporan Penjualan Harian">
                                                <i class="fas fa-trash text-[16px]"></i>
                                            </button>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr class="border">
                            <td colspan="{{ 3 + $kategoriMenu->count() }}" class="text-center p-4">No Record Data</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        {{-- Paginasi --}}
        <div class="mt-4">
            {{ $laporanPenjualanHarian->links() }}
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('grafikPenjualanHarian');
        if (!canvas) return;

        const labels = @json($chartLabels);
        const datasets = @json($chartDatasets);

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    });
</script>
@endpush