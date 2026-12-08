@extends('layout.dashboard')
@section('web_title', 'Manager Laporan Kedatangan Bahan Baku')
@section('menu')
    @include('layout.menu.manager')
@endsection
@section('name_page', 'Edit Formulir Kedatangan Bahan Baku')
@section('content')
    @php
        $decimalUomIds = [2, 3, 4, 6, 8, 9, 11];

        $isDecimalUom = function ($uomId = null) use ($decimalUomIds) {
            return in_array((int) $uomId, $decimalUomIds, true);
        };

        $formatQtyByUom = function ($value, $uomId = null) use ($isDecimalUom) {
            if ($value === null || $value === '') {
                return '-';
            }

            if ($isDecimalUom($uomId)) {
                $formatted = number_format((float) $value, 2, ',', '.');
                return rtrim(rtrim($formatted, '0'), ',');
            }

            return number_format((float) round((float) $value), 0, ',', '.');
        };

        $formatInputQtyByUom = function ($value, $uomId = null) use ($isDecimalUom) {
            if ($value === null || $value === '') {
                return '';
            }

            if ($isDecimalUom($uomId)) {
                $formatted = number_format((float) $value, 2, '.', '');
                return rtrim(rtrim($formatted, '0'), '.');
            }

            return (string) round((float) $value);
        };
    @endphp

<div>
    <div class="mb-6">
        <a href="{{ route('manager.laporanKedatanganBahanBaku') }}" class="group inline-flex items-center gap-2 text-gray-400 hover:text-red-600 transition">
            <i class="fas fa-arrow-left group-hover:text-red-600"></i>
            <span class="group-hover:text-red-600 text-xl font-bold">
                Kembali ke Halaman Laporan Kedatangan Bahan Baku
            </span>
        </a>
    </div>

    <div class="text-[#565725]">
        <div><b>Request Order :</b> {{ \Carbon\Carbon::parse($permintaanBahanBaku->tgl_request)->translatedFormat('l, d F Y \P\u\k\u\l H:i') }} WIB</div>
        <div><b>Approve Time:</b> {{ $permintaanBahanBaku->approved_at ? \Carbon\Carbon::parse($permintaanBahanBaku->approved_at)->translatedFormat('l, d F Y \P\u\k\u\l H:i') . ' WIB' : '-'}}</div>
    </div>

    <form action="{{ route('manager.laporanKedatanganBahanBaku.update', $kedatanganBahanBaku->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="text-[#565725] mb-4">
        <table class="w-full border border-gray-300 text-sm mt-4">
            <thead class="bg-[#565725] text-white">
                <tr>
                    <th class="border p-2 w-[20px]">No</th>
                    <th class="border p-2 w-[200px]">Nama Bahan Baku</th>
                    <th class="border p-2 w-[50px]">Tanggal Kedatangan</th>
                    <th class="border p-2 w-[20px]">Disetujui</th>
                    <th class="border p-2 w-[20px]">Jumlah Kedatangan</th>
                    <th class="border p-2 w-[20px]">UOM</th>
                    <th class="border p-2 w-[150px]">Link Invoice</th>
                    <th class="border p-2 w-[150px]">Keterangan Manager</th>
                    <th class="border p-2 w-[150px]">Status Finance</th>
                    <th class="border p-2 w-[150px]">Confirm Finance</th>
                </tr>
            </thead>
            <tbody id="items">
                @foreach ($kedatanganBahanBakuDetail as $no => $detail)
                    @php
                        $item = $inventori->firstWhere('id', $detail->id_inventori);
                        $reqDetail = $permintaanBahanBakuDetail->firstWhere('id_inventori', $detail->id_inventori);
                        $uomId = $item?->id_uom ?? ($item?->uom?->id ?? null);
                        $allowDecimal = $isDecimalUom($uomId);
                    @endphp
                    <tr class="item-row text-[#565725] text-center">
                        <td class="border text-center w-[20px]">{{ ++$no }}</td>
                        <td class="border p-2 w-[200px]">
                            <select name="id_inventori[]" class="select-bahan w-full text-sm p-2 border rounded focus:ring-green-500 focus:border-green-500" required onchange="updateUOM(this)" readonly>
                                @foreach ($inventori as $invItem)
                                    @if ($detail->id_inventori == $invItem->id)
                                        <option selected value="{{ $invItem->id }}" data-uom="{{ $invItem->uom?->nama_uom ?? '' }}">
                                            {{ $invItem->nama_barang }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </td>
                        <td class="border p-2 w-[20px]">
                            <div class="relative max-w-sm">
                                <input autocomplete="off" value="{{ $detail->tgl_kedatangan ? \Carbon\Carbon::parse($detail->tgl_kedatangan)->format('Y-m-d') : '' }}" name="tgl_kedatangan[]" type="date" placeholder="" class="w-full text-sm border rounded-lg px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                            </div>
                        </td>
                        <td class="border p-2 w-[20px]">
                            {{ $formatQtyByUom($reqDetail?->qty_approve, $uomId) }}
                        </td>
                        <td class="border p-2 w-[20px]">
                            <input
                                type="number"
                                step="{{ $allowDecimal ? 'any' : '1' }}"
                                value="{{ $formatInputQtyByUom($detail->qty_kedatangan, $uomId) }}"
                                name="qty_kedatangan[]"
                                class="w-full text-sm text-[#565725] p-2 border rounded focus:ring-green-500 focus:border-green-500"
                            >
                        </td>
                        <td class="border p-2 text-center text-[#565725] w-[20px]">
                            {{ $item?->uom?->nama_uom ?? '-' }}
                        </td>
                        <td class="border p-2 w-[150px]">
                            <input type="text" value="{{ $detail->lampiran_kedatangan }}" name="lampiran_kedatangan[]" class="w-full text-sm text-[#565725] p-2 border rounded focus:ring-green-500 focus:border-green-500">
                        </td>
                        <td class="border p-2 w-[150px]">
                            <input type="text" value="{{ $detail->keterangan_manager }}" name="keterangan_manager[]" class="w-full text-sm text-[#565725] p-2 border rounded focus:ring-green-500 focus:border-green-500">
                        </td>
                        <td class="border p-2 w-[100px]">
                            {{ $detail->status ?? '-' }}
                        </td>
                        <td class="border p-2 w-[100px]">
                            {{ $detail->confirm ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-10">
            <button type="submit" class="bg-green-600 hover:bg-green-800 text-white px-6 py-2 rounded">
                Simpan Perubahan Kedatangan Bahan Baku
            </button>
        </div>
    </div>
    </form>
</div>
@endsection
