@extends('layout.dashboard')
@section('web_title', 'Inventory Control Laporan Kedatangan Bahan Baku')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Laporan Kedatangan Bahan Baku')

@section('content')
    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs border border-gray-300">
        <table class="w-full text-[#565725]">
            <thead class="bg-[#565725] text-white">
                <tr>
                    <th class="px-3 py-2 font-semibold text-center w-[30px] border border-default">No</th>
                    <th class="px-3 py-2 font-semibold text-center w-[200px] border border-default">Waktu Pembuatan</th>
                    <th class="px-3 py-2 font-semibold text-center w-[200px] border border-default">Verifikasi Kedatangan</th>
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
                            {{ $item->approved_at ? \Carbon\Carbon::parse($item->approved_at)->translatedFormat('l, d F Y \P\u\k\u\l H:i:s \W\I\B') : '-' }}
                        </td>
                        <td class="px-3 py-2 text-center border border-default">
                            <div class="flex gap-2 justify-center">
                                <a href="{{ route('inventoryControl.laporanKedatanganBahanBaku.detail', $item->id) }}"
                                   class="bg-gray-600 hover:bg-gray-800 p-2 rounded-md text-white">
                                    <i class="fas fa-file-alt text-[16px]"></i> Detail
                                </a>
                                <a href="{{ route('inventoryControl.laporanKedatanganBahanBaku.validasi', $item->id) }}"
                                   class="flex-1 bg-green-600 hover:bg-green-800 p-2 rounded-md text-white">
                                    <i class="fas fa-tasks text-[16px]"></i> Validasi Lap. Kedatangan Bahan Baku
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

    {{-- Paginasi --}}
    <div class="mt-4">
        {{ $kedatanganBahanBaku->links() }}
    </div>
@endsection
