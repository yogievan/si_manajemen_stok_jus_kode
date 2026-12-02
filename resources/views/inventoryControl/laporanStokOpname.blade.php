@extends('layout.dashboard')
@section('web_title', 'Inventory Control Laporan Stock Opname')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Laporan Stock Opname')

@section('content')
<div>
    <div class="mb-4">
        <button type="button"
            class="bg-green-600 hover:bg-green-800 p-2 rounded-md text-white"
            data-modal-target="tambah_laporan_stok_opname"
            data-modal-toggle="tambah_laporan_stok_opname">
            <i class="fas fa-plus-circle text-[16px]"></i> Tambah Laporan Stock Opname
        </button>
    </div>

    {{-- Modal Tambah Laporan Stock Opname --}}
    <div id="tambah_laporan_stok_opname"
        data-modal-backdrop="static"
        tabindex="-1"
        aria-hidden="true"
        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-[1000px] max-h-full">
            <div class="relative bg-white rounded-lg shadow-sm">
                <div class="flex items-center justify-between p-4 border-b rounded-t">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Tambah Laporan Stock Opname
                    </h3>
                    <button data-modal-hide="tambah_laporan_stok_opname"
                        type="button"
                        class="text-red-400 bg-transparent hover:bg-red-200 hover:text-red-800 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <div class="p-4 space-y-4">
                    <form action="{{ route('inventoryControl.laporanStokOpname.tambah') }}" method="POST" class="grid grid-cols-1 gap-4">
                        @csrf
                        <div class="text-[#565725]">
                            <label for="date" class="block pb-2 font-semibold">
                                Tanggal Laporan Stok Opname
                            </label>
                            <div class="relative max-w-sm">
                                <input
                                    autocomplete="off"
                                    id="date"
                                    name="tgl_laporan_stok_opname"
                                    type="date"
                                    value="{{ old('tgl_laporan_stok_opname') }}"
                                    placeholder="Pilih tanggal"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                    required
                                >
                            </div>
                        </div>

                        <button type="submit">
                            <div class="bg-green-600 hover:bg-green-800 p-2 rounded-md text-white w-full text-center">
                                <i class="fas fa-plus-circle text-[16px]"></i> Simpan Laporan Stok Opname
                            </div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs border border-gray-300">
        <table class="w-full text-[#565725]">
            <thead class="bg-[#565725] text-white">
                <tr>
                    <th scope="col" class="px-3 py-2 font-semibold text-center w-[30px] border border-default">No</th>
                    <th scope="col" class="px-3 py-2 font-semibold text-center w-[200px] border border-default">Tanggal Laporan Stok Opname</th>
                    <th scope="col" class="px-3 py-2 font-semibold text-center w-[120px] border border-default">Status</th>
                    <th scope="col" class="px-3 py-2 font-semibold text-center w-[250px] border border-default">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if ($laporanStokOpname->count() > 0)
                    @foreach ($laporanStokOpname as $no => $item)
                        @php
                            $tgl = $item->tgl_laporan_penjualan ?? $item->tgl_laporan_stok_opname ?? null;
                        @endphp
                        <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default text-[12px]">
                            <th scope="row" class="px-3 py-2 font-medium text-heading whitespace-nowrap w-[30px] text-center">
                                {{ ++$no }}
                            </th>
                            <td class="px-3 py-2 text-center border border-default w-[200px]">
                                {{ $tgl ? \Carbon\Carbon::parse($tgl)->translatedFormat('d F Y') : '-' }}
                            </td>
                            <td class="px-3 py-2 text-center border border-default w-[120px]">
                                {{ ucfirst($item->status ?? '-') }}
                            </td>
                            <td class="px-3 py-2 border border-default w-[250px] text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="#">
                                        <button class="bg-gray-600 hover:bg-gray-800 p-2 rounded-md text-white">
                                            <i class="fas fa-file-alt text-[16px]"></i> Detail
                                        </button>
                                    </a>

                                    <a href="#" class="flex-auto">
                                        <button class="bg-blue-600 hover:bg-blue-800 p-2 rounded-md text-white w-full">
                                            <i class="fas fa-edit text-[16px]"></i> Edit
                                        </button>
                                    </a>

                                    <a href="#" data-confirm-delete="true">
                                        <button class="bg-red-600 hover:bg-red-800 p-2 rounded-md text-white " window="Hapus Laporan Stok Opname">
                                            <i class="fas fa-trash text-[16px]"></i>
                                        </button>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr class="border">
                        <td colspan="4" class="text-center p-3">No Record Data</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
