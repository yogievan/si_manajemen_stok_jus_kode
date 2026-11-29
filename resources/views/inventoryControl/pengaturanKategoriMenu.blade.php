@extends('layout.dashboard')
@section('web_title', 'Inventory Control Pengaturan')
@section('menu')
    @include('layout.menu.inventoryControl')
@endsection
@section('name_page', 'Pengaturan Kategori Menu')
@section('content')
<div>
    <div class="mb-4">
        <button type="button" class="bg-green-600 hover:bg-green-800 p-2 rounded-md text-white" data-modal-target="tambah_kategori_menu" data-modal-toggle="tambah_kategori_menu">
            <i class="fas fa-plus-circle text-[16px]"></i> Tambah Kategori Menu
        </button>
    </div>

    {{-- Modal Tambah --}}
    <div id="tambah_kategori_menu" data-modal-backdrop="static" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-[1000px] max-h-full">
            <div class="relative bg-white rounded-lg shadow-sm">
                <div class="flex items-center justify-between p-4 border-b rounded-t">
                    <h3 class="text-xl font-semibold text-gray-900">
                        Tambah Kategori Menu Baru
                    </h3>
                    <button data-modal-hide="tambah_kategori_menu" type="button" class="text-red-400 bg-transparent hover:bg-red-200 hover:text-red-800 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>

                <div class="p-4 space-y-4">
                    <form action="{{ route('inventoryControl.pengaturanKategoriMenu.tambah') }}" method="POST" class="grid grid-cols-1 gap-4">
                        @csrf
                        <div class="grid grid-cols-1 gap-2">
                            <label class="font-semibold text-gray-700 text-left">Nama Kategori Menu</label>
                            <input type="text" name="nama_kategori" class="bg-white p-2 rounded border border-gray-300 outline-none w-full font-normal focus:ring-green-500 focus:border-green-500" placeholder="Nama Kategori Menu" required>
                        </div>
                        <button type="submit" class="bg-green-600 hover:bg-green-800 p-2 rounded-md text-white w-full text-center">
                            <i class="fas fa-plus-circle text-[16px]"></i> Simpan Kategori Menu Baru
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="relative max-h-screen overflow-x-auto overflow-y-auto custom-scrollbar bg-white shadow-xs border border-gray-300">
        <table class="w-full text-sm text-left text-[#565725]">
            <thead class="sticky top-0 z-30 bg-[#565725] text-white">
                <tr>
                    <th scope="col" class="px-2 py-1 font-semibold text-center w-[50px] border border-default">
                        No
                    </th>
                    <th scope="col" class="px-2 py-1 font-semibold text-center w-auto border border-default">
                        Nama Kategori Menu
                    </th>
                    <th scope="col" class="px-2 py-1 font-semibold text-center w-[150px] border border-default">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                @if ($kategoriMenu->count() > 0)
                    @foreach ($kategoriMenu as $no => $item)
                    @php
                        $itemId = $item->id ?? $item->id_kategori_menu;
                        $modalEditId = 'edit_kategori_menu_' . $itemId;
                    @endphp
                    <tr class="odd:bg-white even:bg-gray-100 border-b border-gray-300 text-[12px]">
                        <th scope="row" class="px-2 py-1 font-medium text-gray-900 whitespace-nowrap text-center border-r border-gray-300">
                            {{ ++$no }}
                        </th>
                        <td class="px-2 py-1 border-r border-gray-300 w-auto">
                            {{ $item->nama_kategori }}
                        </td>
                        <td class="px-2 py-1 text-center w-[150px]">
                            <div class="flex gap-2 justify-center">
                                <div>
                                    <button type="button" class="bg-blue-600 hover:bg-blue-800 p-2 rounded-md text-white w-full" data-modal-target="{{ $modalEditId }}" data-modal-toggle="{{ $modalEditId }}">
                                        <i class="fas fa-edit text-[16px]"></i> Edit
                                    </button>
                                    <div id="{{ $modalEditId }}" data-modal-backdrop="static" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                        <div class="relative p-4 w-full max-w-[1000px] max-h-full">
                                            <div class="relative bg-white rounded-lg shadow-sm">
                                                <div class="flex items-center justify-between p-4 border-b rounded-t">
                                                    <h3 class="text-xl font-semibold text-gray-900">
                                                        Edit Kategori Menu
                                                    </h3>
                                                    <button data-modal-hide="{{ $modalEditId }}" type="button" class="text-red-400 bg-transparent hover:bg-red-200 hover:text-red-800 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center">
                                                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>

                                                <div class="p-4 space-y-4">
                                                    <form action="{{ route('inventoryControl.pengaturanKategoriMenu.ubah', $item->id) }}" method="POST" class="grid grid-cols-1 gap-4">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="id" value="{{ $item->id }}">
                                                        <div class="grid grid-cols-1 gap-2">
                                                            <label class="font-semibold text-gray-700 text-left">Nama Kategori Menu</label>
                                                            <input type="text" name="nama_kategori" value="{{ $item->nama_kategori }}" class="bg-white p-2 rounded border border-gray-300 outline-none w-full font-normal focus:ring-blue-500 focus:border-blue-500" placeholder="Nama Kategori Menu" required>
                                                        </div>
                                                        <button type="submit" class="bg-blue-600 hover:bg-blue-800 p-2 rounded-md text-white w-full text-center">
                                                            <i class="fas fa-save text-[16px]"></i> Simpan Perubahan
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ route('inventoryControl.pengaturanKategoriMenu.hapus', $item->id) }}" data-confirm-delete="true">
                                        <button type="button" class="bg-red-600 hover:bg-red-800 p-2 rounded-md text-white" window="Hapus Kategori Menu">
                                            <i class="fas fa-trash text-[16px]"></i>
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr class="border border-gray-300">
                        <td colspan="3" class="text-center p-4">No Record Data</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
