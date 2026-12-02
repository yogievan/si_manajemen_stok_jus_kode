@extends('layout.dashboard')
@section('web_title', 'Manager Laporan Penjualan Kasir')
@section('menu')
    @include('layout.menu.manager')
@endsection
@section('name_page', 'Laporan Penjualan Harian')
@section('content')
<div>
    <div class="relative max-h-screen overflow-x-auto overflow-y-auto custom-scrollbar bg-neutral-primary-soft shadow-xs border border-gray-300">
            <table class="w-full text-sm text-left text-[#565725]">
                <thead class="sticky top-0 z-30 bg-[#565725] text-white">
                    <tr>
                        <th scope="col" rowspan="2" class="px-4 py-3 text-center border border-gray-300">
                            No
                        </th>
                        <th scope="col" rowspan="2" class="px-4 py-3 text-center border border-gray-300">
                            Tanggal Laporan Penjualan
                        </th>
                        <th scope="col" colspan="{{ $kategoriMenu->count() }}" class="px-4 py-2 text-center border border-gray-300">
                            Jumlah Penjualan
                        </th>
                        <th scope="col" rowspan="2" class="px-4 py-3 text-center border border-gray-300">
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
                                    {{ ++$no }}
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
                                <a href="{{ route('manager.laporanPenjualanHarian.detail', $item->id) }}" class="block w-full">
                                    <button type="button" class="w-full bg-gray-600 hover:bg-gray-800 p-2 rounded-md text-white inline-flex items-center justify-center gap-1">
                                        <i class="fas fa-file-alt text-[16px]"></i>
                                        <span>Detail</span>
                                    </button>
                                </a>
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
    </div>
</div>
{{-- Paginasi --}}
<div class="mt-4">
    {{ $laporanPenjualanHarian->links() }}
</div>
@endsection
