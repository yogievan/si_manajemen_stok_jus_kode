@extends('layout.dashboard')
@section('web_title', 'Manager Laporan Permintaan Bahan Baku')
@section('menu')
    @include('layout.menu.manager')
@endsection
@section('name_page', 'Edit Formulir Permintaan Bahan Baku')
@section('content')
    @php
        $decimalUomIds = [2, 3, 4, 6, 8, 9, 11];
        $maxLeadTimeInventori = collect($inventori)->max('lead_time') ?? 0;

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
            <a href="{{ route('manager.laporanPermintaanBahanBaku') }}" class="group inline-flex items-center gap-2 text-gray-400 hover:text-red-600 transition">
                <i class="fas fa-arrow-left group-hover:text-red-600"></i>
                <span class="group-hover:text-red-600 text-xl font-bold">
                    Kembali ke Halaman Laporan Permintaan Bahan Baku
                </span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
            <div class="md:col-span-2 bg-white rounded-[15px] border p-3">
                <form action="{{ route('manager.laporanPermintaanBahanBaku.update', $permintaanBahanBaku->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="text-[#565725] mb-4">
                        <div class="pb-2 font-semibold">Tanggal Pengajuan Permintaan Bahan Baku</div>
                        <div class="relative max-w-sm">
                            <input id="date" value="{{ \Carbon\Carbon::parse($permintaanBahanBaku->tgl_request)->format('d-m-Y') }}" name="tgl_request" type="text" placeholder="Pilih tanggal" class="w-full border border-gray-300 rounded-lg px-3 py-2 pr-10 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500"
                            required>

                            <svg class="w-5 h-5 absolute right-3 top-2.5 text-gray-400 pointer-events-none"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7H4v11a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full border border-gray-300 text-sm">
                            <thead class="bg-[#565725] text-white">
                                <tr>
                                    <th class="border p-2 w-[50px]">No</th>
                                    <th class="border p-2 w-[150px]">Nama Bahan Baku</th>
                                    <th class="border p-2 w-[50px]">Jumlah Permintaan</th>
                                    <th class="border p-2 w-[50px]">Sisa stok</th>
                                    <th class="border p-2 w-[50px]">Jumlah Disetujui</th>
                                    <th class="border p-2 w-[50px]">UOM</th>
                                    <th class="border p-2 w-[100px]">Ket. Manager</th>
                                    <th class="border p-2 w-[50px]">Status</th>
                                    <th class="border p-2 w-[100px]">Ket. Purchasing</th>
                                    <th class="border p-2 w-[50px]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="items">
                                @foreach ($permintaanBahanBakuDetail as $no => $detail)
                                    @php
                                        $selectedItem = $inventori->firstWhere('id', $detail->id_inventori);
                                        $uomId = $selectedItem?->id_uom ?? ($selectedItem?->uom?->id ?? null);
                                        $allowDecimal = $isDecimalUom($uomId);
                                    @endphp
                                    <tr class="item-row text-[#565725]">
                                        <td class="border text-center w-[50px]">{{ ++$no }}</td>
                                        <td class="border p-2">
                                            <select name="id_inventori[]" class="select-bahan w-full text-sm p-2 border rounded focus:ring-green-500 focus:border-green-500" required>
                                                <option value="">Pilih Bahan Baku</option>
                                                @foreach ($inventori as $item)
                                                    @php
                                                        $optUomId = $item->id_uom ?? ($item->uom?->id ?? '');
                                                    @endphp
                                                    <option
                                                        {{ $detail->id_inventori == $item->id ? 'selected' : '' }}
                                                        value="{{ $item->id }}"
                                                        data-uom="{{ $item->uom?->nama_uom ?? '' }}"
                                                        data-uom-id="{{ $optUomId }}"
                                                        data-stok="{{ $formatQtyByUom($item->stok, $optUomId) }}"
                                                        data-lead="{{ $item->lead_time ?? 0 }}"
                                                    >
                                                        {{ $item->nama_barang }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="border p-2">
                                            <input autocomplete="off" type="number" step="any" value="{{ $formatInputQtyByUom($detail->qty_request, $uomId) }}" name="qty_request[]" class="qty-request-input w-full text-[#565725] p-2 border rounded focus:ring-green-500 focus:border-green-500" required>
                                        </td>
                                        <td class="border p-2 text-center text-[12px] stok text-[#565725] w-[50px]">
                                            {{ $formatQtyByUom($selectedItem?->stok, $uomId) }}
                                        </td>
                                        <td class="border p-2 text-center text-[12px] text-[#565725] w-[50px]">
                                            {{ $formatQtyByUom($detail->qty_approve, $uomId) }}
                                        </td>
                                        <td class="border p-2 text-center text-[12px] uom text-[#565725] w-[50px]">
                                            {{ $selectedItem?->uom?->nama_uom ?? '-' }}
                                        </td>
                                        <td class="border p-2 text-center text-[#565725]">
                                            <textarea name="keterangan_manager[]" rows="1" class="w-full text-sm text-[#565725] p-2 border rounded focus:ring-green-500 focus:border-green-500" placeholder="(Opsional)" oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'">{{ $detail->keterangan_manager }}</textarea>
                                        </td>
                                        <td class="border p-2 text-center text-[12px] text-[#565725] w-[50px]">
                                            {{ $detail->status ?? '-' }}
                                        </td>
                                        <td class="border p-2 text-center text-[12px] text-[#565725] w-[100px]">
                                            {{ $detail->keterangan_purchasing ?? '-' }}
                                        </td>
                                        <td class="border text-center p-2">
                                            <button type="button" class="bg-red-500 text-white p-1 text-xl rounded w-full" onclick="hapusItem(this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <button type="button" onclick="tambahItem()" class="mt-3 bg-white text-blue-600 px-4 py-2 rounded border border-blue-600 hover:bg-blue-800 hover:text-white"> + Tambah Bahan Baku</button>
                    <div class="mt-10">
                        <button type="submit" class="bg-green-600 hover:bg-green-800 text-white px-6 py-2 rounded">
                            Simpan Pengajuan Permintaan Bahan Baku
                        </button>
                    </div>
                </form>
            </div>

            <div class="md:col-span-1 bg-white rounded-[15px] border p-4 text-[#565725]">
                <div class="font-bold text-sm border-b pb-2 mb-3">
                    KALKULATOR SAFETY STOCK & REORDER POINT
                </div>

                <div class="space-y-3 text-xs">
                    <div>
                        <label for="calc_tgl_mulai" class="block font-semibold mb-1">Tanggal Penjualan Mulai</label>
                        <input type="date" id="calc_tgl_mulai" class="w-full border border-gray-300 rounded-lg px-2.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" onchange="hitungSpkOtomatis()">
                    </div>

                    <div>
                        <label for="calc_tgl_akhir" class="block font-semibold mb-1">Tanggal Penjualan Akhir</label>
                        <input type="date" id="calc_tgl_akhir" class="w-full border border-gray-300 rounded-lg px-2.5 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" onchange="hitungSpkOtomatis()">
                    </div>

                    <div>
                        <label for="calc_inventori" class="block font-semibold mb-1">Inventori yang Dipilih</label>
                        <select id="calc_inventori" class="select-bahan w-full border border-gray-300 rounded-lg px-2.5 py-1.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" onchange="hitungSpkOtomatis()">
                            <option value="" selected disabled>Pilih Inventori</option>
                            @foreach ($inventori as $item)
                                <option value="{{ $item->id }}"
                                    data-lead="{{ $item->lead_time ?? 0 }}"
                                    data-stok="{{ $item->stok ?? 0 }}"
                                    data-uom="{{ $item->uom->nama_uom ?? '' }}">
                                    {{ $item->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div id="calc_alert" class="hidden text-[11px] text-red-600 bg-red-50 border border-red-200 rounded px-2.5 py-1.5"></div>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <div>
                            <label for="calc_d_max" class="block font-semibold mb-1">D_Max</label>
                            <input type="number" step="any" min="0" id="calc_d_max" value="0" readonly class="w-full bg-gray-100 border border-gray-300 rounded px-2 py-1 text-sm text-gray-800">
                        </div>
                        <div>
                            <label for="calc_d_avg" class="block font-semibold mb-1">D_Avg</label>
                            <input type="number" step="any" min="0" id="calc_d_avg" value="0" readonly class="w-full bg-gray-100 border border-gray-300 rounded px-2 py-1 text-sm text-gray-800">
                        </div>
                        <div>
                            <label for="calc_l_item" class="block font-semibold mb-1">L (Lead Time)</label>
                            <input type="number" step="any" min="0" id="calc_l_item" value="0" readonly class="w-full bg-gray-100 border border-gray-300 rounded px-2 py-1 text-sm text-gray-800">
                        </div>
                        <div>
                            <label for="calc_l_max" class="block font-semibold mb-1">L_Max</label>
                            <input type="number" step="any" min="0" id="calc_l_max" value="{{ $maxLeadTimeInventori }}" readonly class="w-full bg-gray-100 border border-gray-300 rounded px-2 py-1 text-sm text-gray-800">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t">
                        <div class="bg-[#565725]/10 rounded-lg p-2.5 text-center">
                            <div class="text-[11px] font-semibold">SAFETY STOCK</div>
                            <div id="hasil_safety_stock" class="text-base font-bold mt-0.5">0</div>
                        </div>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-2.5 text-center">
                            <div class="text-[11px] font-semibold text-green-800">REORDER POINT</div>
                            <div id="hasil_reorder_point" class="text-base font-bold text-green-900 mt-0.5">0</div>
                        </div>
                    </div>

                    <div class="bg-gray-50 border rounded-lg p-2.5 space-y-1.5 text-[14px] text-gray-700">
                        <div class="font-bold text-[#565725]">Rumus</div>
                        <div><b>Safety Stock</b> <br> (D Max × L Max) − (D avg × L)</div>
                        <div><b>Reorder Point (ROP)</b> <br> (D avg × L) + Safety Stock</div>
                        <div class="pt-1 border-t space-y-0.5 text-[12px] text-gray-600">
                            <div class="font-bold text-[#565725]">Keterangan</div>
                            <div><span class="font-semibold">D Max:</span> Jumlah penjualan tertinggi</div>
                            <div><span class="font-semibold">D Avg:</span> Rata-rata penjualan</div>
                            <div><span class="font-semibold">L Max:</span> Waktu pemenuhan bahan baku paling lama</div>
                            <div><span class="font-semibold">L:</span> Waktu pemenuhan bahan baku</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const decimalUomIds = [2, 3, 4, 6, 8, 9, 11];
    const DATA_PENJUALAN_HARIAN = @json($penjualanHarianSpk ?? []);

    function bulatAtasSetengah(nilai) {
        if (isNaN(nilai) || nilai <= 0) return 0;
        const bulatBawah = Math.floor(nilai);
        const pecahan = nilai - bulatBawah;
        return pecahan > 0.5 ? bulatBawah + 1 : bulatBawah;
    }

    function hitungHariRentang(tglMulai, tglAkhir) {
        const start = new Date(tglMulai + 'T00:00:00');
        const end   = new Date(tglAkhir + 'T00:00:00');
        if (isNaN(start.getTime()) || isNaN(end.getTime()) || end < start) {
            return 0;
        }
        return Math.floor((end.getTime() - start.getTime()) / (1000 * 60 * 60 * 24)) + 1;
    }

    function hitungSpkOtomatis() {
        const alertEl = document.getElementById('calc_alert');
        const tglMulai = document.getElementById('calc_tgl_mulai')?.value || '';
        const tglAkhir = document.getElementById('calc_tgl_akhir')?.value || '';
        const idInventori = document.getElementById('calc_inventori')?.value || '';

        const dMaxEl = document.getElementById('calc_d_max');
        const dAvgEl = document.getElementById('calc_d_avg');
        const lItemEl = document.getElementById('calc_l_item');
        const lMaxEl = document.getElementById('calc_l_max');
        const ssEl = document.getElementById('hasil_safety_stock');
        const ropEl = document.getElementById('hasil_reorder_point');

        const selectedCalcOpt = document.getElementById('calc_inventori')?.selectedOptions?.[0];
        const lItem = selectedCalcOpt ? (parseFloat(selectedCalcOpt.getAttribute('data-lead') || '0') || 0) : 0;
        const lMax = parseFloat(lMaxEl?.value || '0') || 0;

        if (lItemEl) lItemEl.value = lItem;

        if (alertEl) {
            alertEl.textContent = '';
            alertEl.classList.add('hidden');
        }

        if (tglMulai && tglAkhir && tglAkhir < tglMulai) {
            if (alertEl) {
                alertEl.textContent = 'Tanggal penjualan akhir tidak boleh lebih awal dari tanggal mulai.';
                alertEl.classList.remove('hidden');
            }
            if (dMaxEl) dMaxEl.value = 0;
            if (dAvgEl) dAvgEl.value = 0;
            if (ssEl) ssEl.innerText = 0;
            if (ropEl) ropEl.innerText = 0;
            return;
        }

        let dMax = 0;
        let dAvg = 0;

        if (idInventori && tglMulai && tglAkhir) {
            const jumlahHari = hitungHariRentang(tglMulai, tglAkhir);
            const perTanggal = DATA_PENJUALAN_HARIAN[idInventori] || {};
            let totalTerjual = 0;

            Object.entries(perTanggal).forEach(([tgl, qty]) => {
                if (tgl >= tglMulai && tgl <= tglAkhir) {
                    const val = parseFloat(qty) || 0;
                    totalTerjual += val;
                    if (val > dMax) {
                        dMax = val;
                    }
                }
            });

            if (jumlahHari > 0) {
                dAvg = totalTerjual / jumlahHari;
            }
        }

        if (dMaxEl) dMaxEl.value = Number(dMax.toFixed(2));
        if (dAvgEl) dAvgEl.value = Number(dAvg.toFixed(2));

        const ssMentah = Math.max(0, (dMax * lMax) - (dAvg * lItem));
        const ssBulat = bulatAtasSetengah(ssMentah);

        const ropMentah = Math.max(0, (dAvg * lItem) + ssBulat);
        const ropBulat = bulatAtasSetengah(ropMentah);

        if (ssEl) ssEl.innerText = ssBulat;
        if (ropEl) ropEl.innerText = ropBulat;
    }

    function initSelect2Kalkulator() {
        const $calc = $('#calc_inventori');
        if ($calc.length === 0) return;

        $calc.select2({
            placeholder: "Pilih Inventori",
            allowClear: true,
            width: '100%'
        })
        .off('select2:select select2:clear')
        .on('select2:select select2:clear', function () {
            hitungSpkOtomatis();
        })
        .on('select2:open', function () {
            const searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) searchField.focus();
        });
    }

    function initSelect2(element) {
        $(element).select2({
            placeholder: "Pilih Bahan Baku",
            allowClear: true,
            width: '100%'
        }).on('select2:select select2:clear change', function () {
            updateUOM(this);
            updateStok(this);

            if (!$(this).is('#calc_inventori') && this.value) {
                const $calcSelect = $('#calc_inventori');
                if ($calcSelect.length) {
                    $calcSelect.val(this.value).trigger('change');
                    hitungSpkOtomatis();
                }
            }
        }).on('select2:open', function () {
            const searchField = document.querySelector('.select2-container--open .select2-search__field');
            if (searchField) {
                searchField.focus();
            }
        });
    }

    $(document).ready(function() {
        initSelect2('#items .select-bahan');
        initSelect2Kalkulator();
        hitungSpkOtomatis();
    });

    function tambahItem(){
        const table = document.getElementById('items');
        const row = document.createElement('tr');
        row.classList.add('item-row', 'text-[#565725]');

        row.innerHTML = `
            <td class="border text-center nomor w-[50px] text-[#565725]"></td>
            <td class="border p-2 text-[#565725]">
                <select name="id_inventori[]" class="select-bahan w-full text-sm p-2 border rounded focus:ring-green-500 focus:border-green-500" required>
                    <option value="" selected disabled>Pilih Bahan Baku</option>
                    @foreach ($inventori as $item)
                        @php
                            $optUomId = $item->id_uom ?? ($item->uom?->id ?? '');
                        @endphp
                        <option
                            value="{{ $item->id }}"
                            data-uom="{{ $item->uom?->nama_uom ?? '' }}"
                            data-uom-id="{{ $optUomId }}"
                            data-stok="{{ $formatQtyByUom($item->stok, $optUomId) }}"
                            data-lead="{{ $item->lead_time ?? 0 }}"
                        >
                            {{ $item->nama_barang }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td class="border p-2">
                <input autocomplete="off" type="number" step="1" name="qty_request[]" class="qty-request-input w-full text-sm text-[#565725] p-2 border rounded focus:ring-green-500 focus:border-green-500" required>
            </td>
            <td class="border p-2 text-center text-[12px] stok text-[#565725] w-[50px]">-</td>
            <td class="border p-2 text-center text-[12px] text-[#565725] w-[50px]">-</td>
            <td class="border p-2 text-center text-[12px] uom text-[#565725] w-[50px]">-</td>
            <td class="border p-2 text-center text-[#565725]">
                <textarea name="keterangan_manager[]" rows="1" class="w-full text-sm p-2 border rounded focus:ring-green-500 focus:border-green-500" placeholder="(Opsional)" oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
            </td>
            <td class="border p-2 text-center text-[12px] text-[#565725] w-[50px]">-</td>
            <td class="border p-2 text-center text-[12px] text-[#565725] w-[100px]">-</td>
            <td class="border text-center p-2">
                <button type="button" class="bg-red-500 text-white p-1 text-xl rounded w-full" onclick="hapusItem(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;

        table.appendChild(row);
        initSelect2(row.querySelector('.select-bahan'));

        updateNomor();
    }

    function hapusItem(button) {
        const itemsBody = document.getElementById('items');
        const row = $(button).closest('tr');
        if (!itemsBody || row.length === 0) return;

        const totalRows = itemsBody.querySelectorAll('.item-row').length;
        if (totalRows <= 1) {
            alert('Minimal harus ada 1 baris bahan baku.');
            return;
        }

        const select = row.find('.select-bahan');
        if (select.hasClass('select2-hidden-accessible')) {
            select.select2('destroy');
        }

        row.remove();
        updateNomor();
    }

    function updateNomor(){
        const rows = document.querySelectorAll('#items .item-row');
        rows.forEach((row, index)=>{
            const nomorCell = row.querySelector('.nomor');
            if(nomorCell) {
                nomorCell.innerText = index + 1;
            }
        });
    }

    function updateUOM(select){
        const selectedOption = $(select).find(':selected');
        const uom = selectedOption.attr("data-uom");
        const row = select.closest("tr");
        if (!row) return;
        const uomCell = row.querySelector(".uom");
        const qtyInput = row.querySelector(".qty-request-input");

        if(uomCell){
            uomCell.innerText = uom ? uom : "-";
        }

        if (qtyInput) {
            qtyInput.step = "any";
            qtyInput.min = "0.01";
        }
    }

    function updateStok(select){
        const selectedOption = $(select).find(':selected');
        const stok = selectedOption.attr("data-stok");
        const row = select.closest("tr");
        if (!row) return;
        const stokCell = row.querySelector(".stok");

        if(stokCell) {
            stokCell.innerText = (stok !== undefined && stok !== "") ? stok : "-";
        }
    }
</script>
@endpush

@push('styles')
<style>
    .select2-container--default .select2-selection--single {
    height: 38px !important;
    min-height: 38px !important;
    display: flex !important;
    align-items: center !important;
    padding: 0 0.75rem !important;
    border: 1px solid #d1d5db !important;
    border-radius: 0.25rem !important;
    box-sizing: border-box !important;
    position: relative !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
    order: 1 !important;
    flex: 1 1 auto !important;
    min-width: 0 !important;
    font-size: 0.875rem !important;
    line-height: 1.25rem !important;
    padding-left: 0 !important;
    padding-right: 0.5rem !important;
    color: #111827 !important;
}

.select2-container--default .select2-selection--single .select2-selection__clear {
    order: 2 !important;
    float: none !important;
    margin-left: auto !important;
    margin-right: 1.5rem !important;
    height: auto !important;
    line-height: normal !important;
    font-size: 1rem !important;
    display: inline-flex !important;
    align-items: center !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    order: 3 !important;
    height: 100% !important;
    top: 0 !important;
    right: 0.5rem !important;
}
</style>
@endpush