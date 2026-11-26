@extends('layout.dashboard')
@section('web_title', 'Manager Laporan Pengeluaran Stok Buah')
@section('menu')
    @include('layout.menu.manager')
@endsection
@section('name_page', 'Formulir Edit Pengeluaran Stok Harian Buah')
@section('content')
@php
    $buahFrozenList = [
        'Mangga Frozen (Buah Utuh)',
        'Sirsak (Buah Utuh)',
        'Strawberry (Buah Utuh)',
        'Blueberry (Buah Utuh)',
        'Blackberry (Buah Utuh)',
        'Markisa (Buah Utuh)',
    ];

    $collectionBuah = collect($inventoriBuah ?? []);

    $buahUtuhList = $collectionBuah->filter(function ($item) {
        return str_contains(strtolower($item->nama_barang ?? ''), 'buah utuh');
    })->values();

    $buahPrepList = $collectionBuah->filter(function ($item) {
        return str_contains(strtolower($item->nama_barang ?? ''), 'buah prep');
    })->values();

    $detailByInv = collect($detailLaporan ?? [])->keyBy('id_inventori');
    $maxRows = max($buahUtuhList->count(), $buahPrepList->count());
@endphp

<div>
    <div class="mb-6">
        <a href="{{ url()->previous() }}" class="group inline-flex items-center gap-2 text-gray-400 hover:text-red-600 transition">
            <i class="fas fa-arrow-left group-hover:text-red-600"></i>
            <span class="group-hover:text-red-600 text-xl font-bold">
                Kembali ke Halaman Sebelumnya
            </span>
        </a>
    </div>

    <form action="{{ route('manager.laporanStokPengeluaranHarianBuah.update', ['id' => $laporanStokHarian->id, 'tanggal' => $tanggal_edit]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="text-[#565725] my-4">
            <div class="pb-2 font-semibold">Tanggal Pengeluaran Buah</div>
            <div class="relative max-w-sm">
                <input autocomplete="off"
                    value="{{ isset($tanggal_edit) ? \Carbon\Carbon::parse($tanggal_edit)->translatedFormat('d-m-Y') : '' }}"
                    type="text"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:outline-none bg-gray-100 cursor-not-allowed"
                    readonly>
                <input type="hidden" name="tgl_request" value="{{ $tanggal_edit ?? '' }}">
                <svg class="w-5 h-5 absolute right-3 top-2.5 text-gray-400"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7H4v11a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>

        <table class="w-full border border-gray-300 text-sm">
            <thead class="text-white">
                <tr>
                    <th class="bg-[#565725] border p-2 w-[50px]">No</th>
                    <th class="bg-[#565725] border p-2 w-[220px]">Nama Buah Utuh</th>
                    <th class="bg-red-500 border p-2 w-[140px]">Buah Susut</th>
                    <th class="bg-blue-700 border p-2 w-[140px]">Keluar<br>(Buah Utuh)</th>
                    <th class="bg-blue-700 border p-2 w-[160px]">Buah Tidak Bisa Digunakan</th>
                    <th class="bg-[#565725] border p-2 w-[220px]">Nama Buah Prep</th>
                    <th class="bg-yellow-500 border p-2 w-[140px]">Hasil Prep</th>
                    <th class="bg-yellow-500 border p-2 w-[140px]">Buah Prep Rusak</th>
                </tr>
            </thead>
            <tbody>
                @for ($i = 0; $i < $maxRows; $i++)
                    @php
                        $buahUtuh = $buahUtuhList->get($i);
                        $buahPrep = $buahPrepList->get($i);

                        $detailUtuh = $buahUtuh ? $detailByInv->get($buahUtuh->id) : null;
                        $detailPrep = $buahPrep ? $detailByInv->get($buahPrep->id) : null;

                        $bgUtuh = ($buahUtuh && in_array($buahUtuh->nama_barang, $buahFrozenList, true))
                            ? 'bg-blue-300'
                            : 'bg-white';

                        $namaDasarPrep = $buahPrep
                            ? trim(str_ireplace('(Buah Prep)', '', $buahPrep->nama_barang))
                            : '';

                        $bgPrep = ($buahPrep && in_array($namaDasarPrep . ' (Buah Utuh)', $buahFrozenList, true))
                            ? 'bg-blue-300'
                            : 'bg-white';

                        $valSusut = old("utuh.$i.buah_susut", (optional($detailUtuh)->buah_susut ?? 0) != 0 ? optional($detailUtuh)->buah_susut : '');
                        $valUtuh  = old("utuh.$i.keluar_buah_utuh", (optional($detailUtuh)->keluar_buah_utuh ?? 0) != 0 ? optional($detailUtuh)->keluar_buah_utuh : '');
                        $valRusak = old("utuh.$i.buah_tidak_bisa_digunakan", (optional($detailUtuh)->buah_tidak_bisa_digunakan ?? 0) != 0 ? optional($detailUtuh)->buah_tidak_bisa_digunakan : '');

                        $valPrep      = old("prep.$i.buah_prep", (optional($detailPrep)->buah_prep ?? 0) != 0 ? optional($detailPrep)->buah_prep : '');
                        $valPrepRusak = old("prep.$i.buah_prep_rusak", (optional($detailPrep)->buah_prep_rusak ?? 0) != 0 ? optional($detailPrep)->buah_prep_rusak : '');
                    @endphp
                    <tr>
                        <td class="border border-gray-300 p-1.5 text-center bg-white w-[40px]">
                            {{ $i + 1 }}
                        </td>

                        <td class="border border-gray-300 {{ $bgUtuh }} p-1.5 w-[220px]">
                            @if ($buahUtuh)
                                <input type="hidden" name="utuh[{{ $i }}][id_inventori]" value="{{ $buahUtuh->id }}">
                                {{ $buahUtuh->nama_barang }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="border border-gray-300 p-1.5 bg-white w-[140px] text-center">
                            @if ($buahUtuh)
                                <input type="number" step="any" name="utuh[{{ $i }}][buah_susut]" value="{{ $valSusut }}" class="w-full text-center">
                            @endif
                        </td>
                        <td class="border border-gray-300 p-1.5 bg-white w-[140px] text-center">
                            @if ($buahUtuh)
                                <input type="number" step="any" name="utuh[{{ $i }}][keluar_buah_utuh]" value="{{ $valUtuh }}" class="w-full text-center">
                            @endif
                        </td>
                        <td class="border border-gray-300 p-1.5 bg-white w-[160px] text-center">
                            @if ($buahUtuh)
                                <input type="number" step="any" name="utuh[{{ $i }}][buah_tidak_bisa_digunakan]" value="{{ $valRusak }}" class="w-full text-center">
                            @endif
                        </td>

                        <td class="border border-gray-300 {{ $bgPrep }} p-1.5 w-[220px]">
                            @if ($buahPrep)
                                <input type="hidden" name="prep[{{ $i }}][id_inventori]" value="{{ $buahPrep->id }}">
                                {{ $buahPrep->nama_barang }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="border border-gray-300 p-1.5 bg-white w-[140px] text-center">
                            @if ($buahPrep)
                                <input type="number" step="any" name="prep[{{ $i }}][buah_prep]" value="{{ $valPrep }}" class="w-full text-center">
                            @endif
                        </td>
                        <td class="border border-gray-300 p-1.5 bg-white w-[140px] text-center">
                            @if ($buahPrep)
                                <input type="number" step="any" name="prep[{{ $i }}][buah_prep_rusak]" value="{{ $valPrepRusak }}" class="w-full text-center">
                            @endif
                        </td>
                    </tr>
                @endfor
            </tbody>
        </table>

        <div class="mt-10">
            <button type="submit" class="bg-green-600 hover:bg-green-800 text-white px-6 py-2 rounded">
                Simpan Perubahan Laporan Buah
            </button>
        </div>
    </form>
</div>
@endsection
