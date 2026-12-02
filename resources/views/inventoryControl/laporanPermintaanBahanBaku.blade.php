@extends('layout.dashboard')
@section('web_title', 'Inventory Control Laporan Permintaan Bahan Baku')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Laporan Permintaan Bahan Baku')
@section('content')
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
                    <th scope="col" class="px-3 py-2 font-semibold text-center w-[220px] border border-default">
                        Waktu Approval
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
                                {{ ++$no }}
                            </th>
                            <td class="px-3 py-2 text-center border border-default w-[140px]">
                                {{ \Carbon\Carbon::parse($item->tgl_request)->translatedFormat('d F Y') }}
                            </td>
                            <td class="px-3 py-2 text-center border border-default w-[140px]">
                                {{ \Carbon\Carbon::parse($item->tgl_request)->translatedFormat('\P\u\k\u\l H:i:s') }} WIB
                            </td>
                            <td class="px-3 py-2 text-center border border-default w-[220px]">
                                {{ $item->approved_at ? \Carbon\Carbon::parse($item->approved_at)->translatedFormat('l, d F Y \P\u\k\u\l H:i:s') . ' WIB' : '-' }}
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
                        <td colspan="5" class="text-center p-2">No Record Data</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    {{-- Paginasi --}}
    <div class="mt-4">
        {{ $permintaanBahanBaku->links() }}
    </div>
@endsection
