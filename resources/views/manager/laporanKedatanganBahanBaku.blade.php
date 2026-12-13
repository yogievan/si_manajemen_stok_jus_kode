@extends('layout.dashboard')
@section('web_title', 'Manager Laporan Kedatangan Stok Bahan Baku')
@section('menu')
    @include('layout.menu.manager')
@endsection
@section('name_page', 'Laporan Kedatangan Stok Bahan Baku dan Buah')
@section('content')
    <div>
        <div class="text-[20px] font-semibold mb-1">Tabel Permintaan Bahan Baku Yang Telah Disetujui Oleh Tim Inventory Control</div>
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs border border-gray-300">
            <table class="w-full text-[#565725]">
                <thead class="bg-[#565725] text-white">
                    <tr>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[30px] border border-default">No</th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[200px] border border-default">Waktu Permintaan</th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[200px] border border-default">Waktu Approval oleh Inventori Control</th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[100px] border border-default">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($permintaanBahanBaku->count() > 0)
                        @foreach ($permintaanBahanBaku as $no => $item)
                            @php
                                $sudahAdaLaporan = in_array((int) $item->id, $idPermintaanSudahAdaLaporan ?? [], true);
                            @endphp
                            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default text-[12px]">
                                <th scope="row" class="px-3 py-2 font-medium text-heading whitespace-nowrap w-[30px] text-center">
                                    {{ ++$no }}
                                </th>
                                <td class="px-3 py-2 text-center border border-default w-[100px]">
                                    {{ $item->tgl_request ? \Carbon\Carbon::parse($item->tgl_request)->translatedFormat('l, d F Y \P\u\k\u\l H:i:s') . ' WIB' : '-' }}
                                </td>
                                <td class="px-3 py-2 text-center border border-default w-[200px]">
                                    {{ $item->approved_at ? \Carbon\Carbon::parse($item->approved_at)->translatedFormat('l, d F Y \P\u\k\u\l H:i:s') . ' WIB' : '-' }}
                                </td>
                                <td class="px-3 py-2 text-center border border-default">
                                    <div class="flex gap-2 justify-center items-center">
                                        <a href="{{ route('manager.laporanPermintaanBahanBaku.detail', $item->id) }}">
                                            <button type="button" class="w-full bg-gray-600 hover:bg-gray-800 p-2 rounded-md text-white">
                                                <i class="fas fa-file-alt text-[16px]"></i> Detail
                                            </button>
                                        </a>
                                        @if ($sudahAdaLaporan)
                                            <button type="button" disabled title="Laporan kedatangan sudah dibuat"
                                                class="flex-auto bg-gray-400 cursor-not-allowed p-2 rounded-md text-white flex items-center gap-1 justify-center opacity-70">
                                                <i class="fas fa-check-circle text-[16px]"></i> Sudah Dibuat
                                            </button>
                                        @else
                                            <a href="{{ route('manager.laporanKedatanganBahanBaku.tambah', $item->id) }}" class="flex-auto">
                                                <button type="button" class="w-full bg-green-600 hover:bg-green-800 p-2 rounded-md text-white flex items-center gap-1 justify-center">
                                                    <i class="fas fa-plus-circle text-[16px]"></i> Buat Lap. Kedatangan
                                                </button>
                                            </a>
                                        @endif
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
        <div class="mt-10 text-[20px] font-semibold mb-1">Tabel Kedatangan Bahan Baku</div>
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs border border-gray-300">
            <table class="w-full text-[#565725]">
                <thead class="bg-[#565725] text-white">
                    <tr>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[30px] border border-default">No</th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[200px] border border-default">Waktu Pembuatan</th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[200px] border border-default">Validasi Kedatangan oleh Inventori Control</th>
                        <th scope="col" class="px-3 py-2 font-semibold text-center w-[100px] border border-default">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($kedatanganBahanBaku->count() > 0)
                        @foreach ($kedatanganBahanBaku as $no => $item)
                            @php
                                $sudahDivalidasi = !empty($item->approved_at);
                            @endphp
                            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default text-[12px]">
                                <th scope="row" class="px-3 py-2 font-medium text-heading whitespace-nowrap w-[30px] text-center">
                                    {{ ++$no }}
                                </th>
                                <td class="px-3 py-2 text-center border border-default w-[100px]">
                                    {{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, d F Y \P\u\k\u\l H:i:s') . ' WIB' : '-' }}
                                </td>
                                <td class="px-3 py-2 text-center border border-default w-[200px]">
                                    {{ $item->approved_at ? \Carbon\Carbon::parse($item->approved_at)->translatedFormat('l, d F Y \P\u\k\u\l H:i:s') . ' WIB' : '-' }}
                                </td>
                                <td class="px-3 py-2 text-center border border-default">
                                    <div class="flex gap-2 justify-center items-center">
                                        <a href="{{ route('manager.laporanKedatanganBahanBaku.detail', $item->id) }}">
                                            <button type="button" class="w-full bg-gray-600 hover:bg-gray-800 p-2 rounded-md text-white">
                                                <i class="fas fa-file-alt text-[16px]"></i> Detail
                                            </button>
                                        </a>
                                        @if ($sudahDivalidasi)
                                            <button type="button" disabled title="Laporan kedatangan sudah divalidasi"
                                                class="flex-1 bg-gray-400 cursor-not-allowed p-2 rounded-md text-white flex items-center gap-1 justify-center opacity-70">
                                                <i class="fas fa-lock text-[16px]"></i> Tervalidasi
                                            </button>
                                        @else
                                            <a href="{{ route('manager.laporanKedatanganBahanBaku.edit', $item->id) }}" class="flex-1">
                                                <button type="button" class="w-full bg-yellow-400 hover:bg-yellow-500 p-2 rounded-md text-white flex items-center gap-1 justify-center">
                                                    <i class="fas fa-edit text-[16px]"></i> Edit Lap. Kedatangan
                                                </button>
                                            </a>
                                            <a href="{{ route('manager.laporanKedatanganBahanBaku.hapus', $item->id) }}" data-confirm-delete="true">
                                                <button type="button" class="bg-red-600 hover:bg-red-800 px-2 py-2 rounded-md text-white">
                                                    <i class="fas fa-trash text-[16px]"></i>
                                                </button>
                                            </a>
                                        @endif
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
            {{ $kedatanganBahanBaku->links() }}
        </div>
    </div>
@endsection
