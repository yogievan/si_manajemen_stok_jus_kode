@extends('layout.dashboard')
@section('web_title', 'Manager Dashboard')
@section('menu')
    @include('layout.menu.manager')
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

<div class="bg-white rounded-[15px] border min-h-15 p-4 mb-10">
    <div class="text-[#565725] font-bold text-[18px] mb-4">LAPORAN STOK HARIAN (PERIODE BULAN)</div>
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs border border-gray-300">
        <table class="w-full text-[#565725]">
            <thead class="bg-[#565725] text-white">
                <tr>
                    <th scope="col" class="px-3 py-2 font-semibold text-center w-[30px] border border-default">
                        No
                    </th>
                    <th scope="col" class="px-3 py-2 font-semibold text-center w-[100px] border border-default">
                        Periode Laporan Stok Harian
                    </th>
                    <th scope="col" class="px-3 py-2 font-semibold text-center w-[200px] border border-default">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                @if ($laporanStokHarian->count() >0)
                    @foreach ($laporanStokHarian as $no => $item)
                        <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default text-[12px]">
                            <th scope="row" class="px-3 py-2 font-medium text-heading whitespace-nowrap w-[30px] text-center">
                                {{++$no}}
                            </th>
                            <td class="px-3 py-2 text-center border border-default w-[100px]">
                                    <b> {{ \Carbon\Carbon::createFromFormat('!m', $item->bulan)->translatedFormat('F') }} - {{ $item->tahun }} </b>
                            </td>
                            <td class="px-3 py-2 border border-default w-[200px] text-center">
                                <a href="{{ route('manager.laporanStokHarian.detail', $item->id) }}" class="block w-full">
                                    <button type="button" class="w-full bg-gray-600 hover:bg-gray-800 p-2 rounded-md text-white inline-flex items-center justify-center gap-1">
                                        <i class="fas fa-file-alt text-[16px]"></i>
                                        <span>Detail Laporan Stok Harian</span>
                                    </button>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr class="border">
                        <td colspan="8" class="text-center p-2">No Record Data</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">
    {{ $laporanStokHarian->links() }}
</div>

@php
    $chartItems = $laporanPenjualanHarian->getCollection()->take(7)->reverse()->values();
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
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div class="mb-4">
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