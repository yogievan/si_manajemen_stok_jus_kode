@extends('layout.dashboard')
@section('web_title', 'Inventory Control Laporan Permintaan Bahan Baku')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Validasi Formulir Permintaan Bahan Baku')
@section('content')
    @php
        // ID UOM desimal: 2 (Pack), 3 (Pcs), 4 (Kg), 6 (Liter), 8 (Kaleng), 9 (Botol), 11 (Box)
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
            <a href="{{ route('inventoryControl.laporanPermintaanBahanBaku') }}" class="group inline-flex items-center gap-2 text-gray-400 hover:text-red-600 transition">
                <i class="fas fa-arrow-left group-hover:text-red-600"></i>
                <span class="group-hover:text-red-600 text-xl font-bold">
                    Kembali ke Halaman Laporan Permintaan Bahan Baku
                </span>
            </a>
        </div>
        <div class="text-[#565725] mb-4 flex gap-2">
            <div class="pb-2">Waktu Pengajuan Permintaan Bahan Baku : </div>
            <div class="font-bold">{{ \Carbon\Carbon::parse($permintaanBahanBaku->tgl_request)->translatedFormat('l, d F Y \P\u\k\u\l H:i') }} WIB</div>
        </div>
        <form action="{{ route('inventoryControl.laporanPermintaanBahanBaku.validasi.simpan', $permintaanBahanBaku->id) }}" method="POST">
        @csrf
        @method('PUT')
        <table class="w-full border border-gray-300 text-sm">
        <thead class="bg-[#565725] text-white">
            <tr>
                <th class="border p-2 w-[50px]">No</th>
                <th class="border p-2 w-[150px]">Nama Bahan Baku</th>
                <th class="border p-2 w-[50px]">Jumlah Permintaan</th>
                <th class="border p-2 w-[50px]">Sisa stok</th>
                <th class="border p-2 w-[50px]">UOM</th>
                <th class="border p-2 w-[50px]">Jumlah Disetujui</th>
                <th class="border p-2 w-[100px]">Ket. Manager</th>
                <th class="border p-2 w-[50px]">Status</th>
                <th class="border p-2 w-[100px]">Ket. Purchasing</th>
            </tr>
            </thead>
        <tbody id="items">
            @foreach ($permintaanBahanBakuDetail as $no => $detail)
                @php
                    $item = $inventori->firstWhere('id', $detail->id_inventori);
                    $uomId = $item?->id_uom ?? ($item?->uom?->id ?? null);
                    $allowDecimal = $isDecimalUom($uomId);
                @endphp
                <tr class="item-row text-[#565725]">
                    <td class="border text-center w-[50px]">{{ ++$no }}</td>
                    <td class="border p-2">
                        <div>{{ $item?->nama_barang ?? '-' }}</div>
                    </td>
                    <td class="border p-2 text-center bg-gray-700 text-white">{{ $formatQtyByUom($detail->qty_request, $uomId) }}</td>
                    <td class="border p-2 text-center text-[12px] stok text-[#565725] w-[50px]">
                        {{ $formatQtyByUom($item?->stok, $uomId) }}
                    </td>
                    <td class="border p-2 text-center text-[12px] text-[#565725] w-[50px]">
                        {{ $item?->uom?->nama_uom ?? '-' }}
                    </td>
                    <td class="border p-2 text-center text-[#565725]">
                        <input
                            type="number"
                            step="{{ $allowDecimal ? 'any' : '1' }}"
                            name="qty_approve[]"
                            value="{{ $formatInputQtyByUom($detail->qty_request, $uomId) }}"
                            class="w-full text-sm p-2 border rounded focus:ring-green-500 focus:border-green-500"
                            required
                        >
                    </td>
                    <td class="border p-2 text-center text-[#565725]">
                        {{ $detail->keterangan_manager ?? '-' }}
                    </td>
                    <td class="border p-2 text-center text-[#565725]">
                        <select name="status[]" class="w-full text-sm p-2 border rounded focus:ring-green-500 focus:border-green-500" required>
                            <option value="Approve" {{ $detail->status == 'Approve' ? 'selected' : '' }}>Approve</option>
                            <option value="Reject" {{ $detail->status == 'Reject' ? 'selected' : '' }}>Reject</option>
                        </select>
                    </td>
                    <td class="border p-2 text-center text-[#565725]">
                        <textarea name="keterangan_purchasing[]" rows="1" class="w-full text-sm p-2 border rounded focus:ring-green-500 focus:border-green-500" placeholder="(Opsional)" oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'">{{ $detail->keterangan_purchasing }}</textarea>
                    </td>
                    <td hidden>
                        <input type="hidden" name="id_detail[]" value="{{ $detail->id }}">
                    </td>
                </tr>
            @endforeach
        </tbody>
        </table>
           <div class="mt-10">
                <button type="submit" class="bg-green-600 hover:bg-green-800 text-white px-6 py-2 rounded">
                    Validasi Pengajuan Permintaan Bahan Baku
                </button>
            </div>
        </form>
    </div>
@endsection
