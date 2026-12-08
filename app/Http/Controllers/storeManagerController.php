<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Redirect;
use App\Models\Kategori;
use App\Models\uom;
use App\Models\Inventori;
use App\Models\permintaanBahanBaku;
use App\Models\permintaanBahanBakuDetail;
use App\Models\kedatanganBahanBaku;
use App\Models\kedatanganBahanBakuDetail;
use App\Models\laporanStokHarian;
use App\Models\laporanStokHarianDetail;
use App\Models\laporanPenjualanHarian;
use App\Models\kategoriMenu;
use App\Models\menu;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class storeManagerController extends Controller
{
    public function dashboardManager()
    {
        $totalProduk = inventori::count();
        $totalMenu = menu::count();
        $tglDashboard = Carbon::now()->format('d F Y');
        $laporanPenjualanHarian = laporanPenjualanHarian::with('details.menu')
            ->orderBy('tgl_laporan_penjualan', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(7);
        $kategoriMenu = kategoriMenu::all();
        $laporanStokHarian = laporanStokHarian::orderBy('id', 'desc')->paginate(12);
        return view('manager.dashboard', compact('totalProduk', 'totalMenu', 'tglDashboard', 'laporanPenjualanHarian', 'kategoriMenu', 'laporanStokHarian'));
    }

    public function inventoriManager()
    {
        $inventori = Inventori::orderBy('id', 'asc')->get();
        $kategori = Kategori::all();
        $colorMap = [
            1 => 'bg-amber-200',
            2 => 'bg-blue-300',
            3 => 'bg-red-300',
            4 => 'bg-green-400',
            5 => 'bg-black text-white',
            6 => 'bg-red-600 text-white',
        ];
        $uom = uom::all();
        return view('manager.inventori',compact('inventori', 'kategori', 'uom', 'colorMap'));
    }

    public function laporanPermintaanBahanBakuManager()
    {
        $permintaanBahanBaku = permintaanBahanBaku::orderBy('id', 'desc')->paginate(15);
        return view('manager.laporanPermintaanBahanBaku',compact('permintaanBahanBaku'));
    }
    public function detailLaporanPermintaanBahanBakuManager($id)
    {
        $uom = uom::all();
        $inventori = Inventori::with('uom')->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $id)->get();
        return view('manager.detailLaporanPermintaanBahanBaku', compact('permintaanBahanBaku', 'permintaanBahanBakuDetail', 'inventori', 'uom'));
    }
    public function tambahLaporanPermintaanBahanBakuManager()
    {
        $uom = uom::all();
        $inventori = Inventori::with('uom')->get();
        $permintaanBahanBaku = permintaanBahanBaku::orderBy('id', 'desc')->get();

        $salesDateCol = null;
        if (Schema::hasTable('laporan_penjualan_harian')) {
            $salesCols = Schema::getColumnListing('laporan_penjualan_harian');
            foreach (['tgl_laporan_penjualan', 'tanggal_penjualan', 'tgl_penjualan', 'tanggal', 'created_at'] as $col) {
                if (in_array($col, $salesCols, true)) {
                    $salesDateCol = $col;
                    break;
                }
            }
        }

        $recipeQtyCol = null;
        if (Schema::hasTable('detail_resep_menu')) {
            $recipeCols = Schema::getColumnListing('detail_resep_menu');
            foreach (['jumlah_bahan', 'jumlah_kebutuhan', 'qty_bahan', 'jumlah', 'takaran', 'qty'] as $col) {
                if (in_array($col, $recipeCols, true)) {
                    $recipeQtyCol = $col;
                    break;
                }
            }
            if ($recipeQtyCol === null) {
                foreach ($recipeCols as $col) {
                    if (preg_match('/(jumlah|qty|takaran)/i', $col) && !str_starts_with($col, 'id_')) {
                        $recipeQtyCol = $col;
                        break;
                    }
                }
            }
        }
        $penjualanHarianSpk = [];

        if ($salesDateCol !== null && $recipeQtyCol !== null) {
            $dateExpr = "ljp.`{$salesDateCol}`";

            $rows = DB::table('detail_laporan_penjualan_harian as djp')
                ->join('laporan_penjualan_harian as ljp', 'djp.id_laporan_penjualan', '=', 'ljp.id')
                ->join('detail_resep_menu as drm', 'djp.id_menu', '=', 'drm.id_menu')
                ->groupBy('drm.id_inventori', DB::raw("DATE({$dateExpr})"))
                ->selectRaw("drm.id_inventori, DATE({$dateExpr}) as tgl, SUM(djp.jumlah_terjual * drm.`{$recipeQtyCol}`) as total_harian")
                ->get();

            foreach ($rows as $row) {
                $penjualanHarianSpk[(int) $row->id_inventori][(string) $row->tgl] = (float) $row->total_harian;
            }
        }

        return view('manager.tambahLaporanPermintaanBahanBaku', compact(
            'inventori',
            'uom',
            'permintaanBahanBaku',
            'penjualanHarianSpk'
        ));
    }
    public function simpanTambahLaporanPermintaanBahanBakuManager(Request $request)
    {
        $request->validate([
            'tgl_request' => 'required',
            'id_inventori' => 'required|array',
            'qty_request' => 'required|array',
            'keterangan_manager' => 'required|array',
        ]);
        $tanggal = Carbon::parse($request->tgl_request)->setTimeFrom(Carbon::now());
        $laporanPermintaanBahanBaku = permintaanBahanBaku::create([
            'tgl_request' => $tanggal,
            'keterangan_manager' => $request->keterangan_manager,
        ]);
        foreach($request->id_inventori as $key => $inventori){
            permintaanBahanBakuDetail::create([
                'id_laporan_permintaan' => $laporanPermintaanBahanBaku->id,
                'id_inventori' => $inventori,
                'qty_request' => $request->qty_request[$key],
                'keterangan_manager' => $request->keterangan_manager[$key],
                'status' => 'Pending',
            ]);
        }
        Alert::toast('Laporan Pengajuan Bahan Baku Berhasil di tambahakan!','success');
        return redirect()->route('manager.laporanPermintaanBahanBaku');
    }
    public function editLaporanPermintaanBahanBakuManager($id)
    {
        $uom = uom::all();
        $inventori = Inventori::with('uom')->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $id)->get();
        return view('manager.editLaporanPermintaanBahanBaku', compact('inventori', 'uom', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }
    public function simpanEditLaporanPermintaanBahanBakuManager(Request $request, $id)
    {
        $request->validate([
            'tgl_request' => 'required',
            'id_inventori' => 'required|array',
            'qty_request' => 'required|array',
            'keterangan_manager' => 'required|array',
        ]);
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $tanggal = Carbon::createFromFormat('d-m-Y', $request->tgl_request)->setTimeFrom(Carbon::now());
        $permintaanBahanBaku->update([
            'tgl_request' => $tanggal,
        ]);

        permintaanBahanBakuDetail::where('id_laporan_permintaan', $id)->delete();

        foreach ($request->id_inventori as $key => $inventori) {
            permintaanBahanBakuDetail::create([
                'id_laporan_permintaan' => $id,
                'id_inventori' => $inventori,
                'qty_request' => $request->qty_request[$key],
                'keterangan_manager' => $request->keterangan_manager[$key],
            ]);
        }
        Alert::toast('Pengajuan Bahan Baku Berhasil di rubah!','success');
        return redirect()->route('manager.laporanPermintaanBahanBaku');
    }

    public function hapusLaporanPermintaanBahanBakuManager($id)
    {
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $permintaanBahanBaku->delete();
        Alert::toast('Laporan Pengajuan Bahan Baku Berhasil di hapus!','success');
        return redirect()->route('manager.laporanPermintaanBahanBaku');
    }

    public function laporanKedatanganBahanBakuManager()
    {
        $kedatanganBahanBaku = kedatanganBahanBaku::orderBy('id', 'desc')->paginate(10);
        $permintaanBahanBaku = permintaanBahanBaku::orderBy('id', 'desc')->where('approved_at', '!=', null)->paginate(10);
        return view('manager.laporanKedatanganBahanBaku',compact('permintaanBahanBaku', 'kedatanganBahanBaku'));
    }

    public function detailLaporanKedatanganBahanBakuManager($id)
    {
        $uom = uom::all();
        $inventori = Inventori::with('uom')->get();
        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $kedatanganBahanBakuDetail = kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $id)->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($kedatanganBahanBaku->id_request);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $kedatanganBahanBaku->id_request)->get();
        return view('manager.detailLaporanKedatanganBahanBaku', compact('inventori', 'uom', 'kedatanganBahanBaku', 'kedatanganBahanBakuDetail', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }

    public function tambahLaporanKedatanganBahanBakuManager($id)
    {
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $inventori = Inventori::with('uom')->get();
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $id)->get();
        return view('manager.tambahLaporanKedatanganBahanBaku', compact('permintaanBahanBaku', 'permintaanBahanBakuDetail', 'inventori'));
    }
    public function simpanTambahLaporanKedatanganBahanBakuManager(Request $request, $id)
    {
        $request->validate([
            'id_inventori' => 'required|array',
            'id_inventori.*' => 'required|exists:inventori,id',
            'qty_kedatangan' => 'nullable|array',
            'qty_kedatangan.*' => 'nullable|numeric|min:0',
            'lampiran_kedatangan' => 'nullable|array',
            'keterangan_manager' => 'nullable|array',
            'tgl_kedatangan' => 'nullable|array',
            'tgl_kedatangan.*' => 'nullable|date',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $laporanKedatanganBahanBaku = kedatanganBahanBaku::create([
                    'id_request' => $id,
                ]);

                foreach ($request->id_inventori as $key => $idInventori) {
                    $qtyKedatangan = (float) ($request->qty_kedatangan[$key] ?? 0);

                    kedatanganBahanBakuDetail::create([
                        'id_laporan_kedatangan' => $laporanKedatanganBahanBaku->id,
                        'id_inventori' => $idInventori,
                        'tgl_kedatangan' => !empty($request->tgl_kedatangan[$key])
                            ? Carbon::parse($request->tgl_kedatangan[$key])->setTimeFrom(Carbon::now())
                            : null,
                        'qty_kedatangan' => $qtyKedatangan,
                        'lampiran_kedatangan' => $request->lampiran_kedatangan[$key] ?? null,
                        'keterangan_manager' => $request->keterangan_manager[$key] ?? null,
                        'status' => 'Pending',
                    ]);

                    if ($qtyKedatangan > 0) {
                        Inventori::where('id', $idInventori)->increment('stok', $qtyKedatangan);
                    }
                }
            });

            Alert::toast('Laporan Kedatangan Bahan Baku Berhasil di tambahakan!', 'success');
            return redirect()->route('manager.laporanKedatanganBahanBaku');
        } catch (\Throwable $e) {
            Alert::toast('Gagal menyimpan laporan kedatangan bahan baku!', 'error');
            return redirect()->back()->withInput();
        }
    }

    public function editLaporanKedatanganBahanBakuManager($id)
    {
        $uom = uom::all();
        $inventori = Inventori::with('uom')->get();
        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $kedatanganBahanBakuDetail = kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $id)->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($kedatanganBahanBaku->id_request);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $kedatanganBahanBaku->id_request)->get();
        return view('manager.editLaporanKedatanganBahanBaku', compact('inventori', 'uom', 'kedatanganBahanBaku', 'kedatanganBahanBakuDetail', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }

    public function simpanEditLaporanKedatanganBahanBakuManager(Request $request, $id)
    {
        $request->validate([
            'id_inventori' => 'required|array',
            'qty_kedatangan' => 'nullable|array',
            'lampiran_kedatangan' => 'nullable|array',
            'keterangan_manager' => 'nullable|array',
            'tgl_kedatangan' => 'nullable|array',
            'tgl_kedatangan.*' => 'nullable|date',
        ]);

        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $detailLama = kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $id)->paginate(15);
        foreach ($detailLama as $lama) {
            $inventoriLama = Inventori::find($lama->id_inventori);
            if ($inventoriLama) {
                $inventoriLama->stok -= $lama->qty_kedatangan;
                $inventoriLama->save();
            }
        }
        kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $id)->delete();
        foreach($request->id_inventori as $key => $id_inv){
            $qty_baru = $request->qty_kedatangan[$key] ?? 0;

            kedatanganBahanBakuDetail::create([
                'id_laporan_kedatangan' => $id,
                'id_inventori' => $id_inv,
                'tgl_kedatangan' => !empty($request->tgl_kedatangan[$key]) ? Carbon::parse($request->tgl_kedatangan[$key])->setTimeFrom(Carbon::now()) : null,
                'qty_kedatangan' => $qty_baru,
                'lampiran_kedatangan' => $request->lampiran_kedatangan[$key] ?? null,
                'keterangan_manager' => $request->keterangan_manager[$key] ?? null,
                'status' => 'Pending',
            ]);
            $inventoriBaru = Inventori::find($id_inv);
            if ($inventoriBaru) {
                $inventoriBaru->stok += $qty_baru;
                $inventoriBaru->save();
            }
        }

        Alert::toast('Laporan Kedatangan Bahan Baku Berhasil di rubah!','success');
        return redirect()->route('manager.laporanKedatanganBahanBaku', compact('kedatanganBahanBaku'));
    }

    public function hapusLaporanKedatanganBahanBakuManager($id)
    {
        DB::beginTransaction();

        try {
            $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
            $details = kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $kedatanganBahanBaku->id)->get();

            foreach ($details as $detail) {
                $qty = (float) $detail->qty_kedatangan;

                if ($detail->id_inventori && $qty > 0) {
                    $inventori = Inventori::find($detail->id_inventori);
                    if ($inventori) {
                        $inventori->update([
                            'stok' => (float) $inventori->stok - $qty,
                        ]);
                    }
                }
            }

            kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $kedatanganBahanBaku->id)->delete();
            $kedatanganBahanBaku->delete();

            DB::commit();
            Alert::toast('Laporan Kedatangan Bahan Baku dan stok berhasil dikembalikan!', 'success');
            return redirect()->route('manager.laporanKedatanganBahanBaku');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::toast('Gagal menghapus laporan kedatangan: ' . $e->getMessage(), 'error');
            return redirect()->back();
        }
    }

    public function laporanStokHarianManager()
    {
        $laporanStokHarian = laporanStokHarian::orderBy('id', 'desc')->paginate(12);
        return view('manager.laporanStokHarian', compact('laporanStokHarian'));
    }
    public function detailLaporanStokHarianManager($id)
    {
        $laporanStokHarian = laporanStokHarian::findOrFail($id);
        $dataKedatangan = kedatanganBahanBakuDetail::whereMonth('tgl_kedatangan', $laporanStokHarian->bulan)
            ->whereYear('tgl_kedatangan', $laporanStokHarian->tahun)
            ->get();
        $dataStok = laporanStokHarianDetail::from('detail_laporan_stok_harian as stok')
            ->join('inventori as inv', 'stok.id_inventori', '=', 'inv.id')
            ->whereMonth('stok.tgl_keluar', $laporanStokHarian->bulan)
            ->whereYear('stok.tgl_keluar', $laporanStokHarian->tahun)
            ->select(
                'stok.id',
                'stok.id_laporan_stok_harian',
                'stok.id_inventori',
                'stok.tgl_keluar',
                'inv.nama_barang',
                'stok.stok_keluar',
                'stok.keluar_buah_utuh',
                'stok.buah_susut',
                'stok.buah_tidak_bisa_digunakan',
                'stok.buah_prep',
                'stok.buah_prep_rusak',
                'stok.stok_akhir'
            )
            ->get();

        $inventori = Inventori::with('uom')
            ->orderBy('id_kategori', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $kategori = Kategori::all();

        $colorMap = [
            1 => 'bg-amber-200',
            2 => 'bg-blue-300',
            3 => 'bg-red-300',
            4 => 'bg-green-400',
            5 => 'bg-black text-white',
            6 => 'bg-red-600 text-white',
        ];

        $uom = uom::all();
        $jumlahHari = \Carbon\Carbon::createFromDate($laporanStokHarian->tahun, $laporanStokHarian->bulan, 1)->daysInMonth;

        return view('manager.detailLaporanStockHarian', compact('laporanStokHarian','inventori','kategori','colorMap','uom','jumlahHari','dataStok','dataKedatangan'
        ));
    }
    public function tambahLaporanPengeluaranStokHarianBahanBakuManager($id)
    {
        $laporanStokHarian = laporanStokHarian::findOrFail($id);
        $uom = uom::all();
        $kategori = Kategori::all();
        $inventori = Inventori::with('uom')
            ->where('id_kategori', '!=', 3)
            ->orderBy('id_kategori', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return view('manager.tambahLaporanPengeluaranStokBahanBaku', compact(
            'inventori',
            'uom',
            'kategori',
            'laporanStokHarian'
        ));
    }

    public function simpanTambahLaporanPengeluaranStokHarianBahanBakuManager(Request $request, $id)
    {
        $request->validate([
            'tgl_keluar' => 'required|date',
            'id_inventori' => 'required|array',
            'stok_keluar' => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            $tglRequest = Carbon::parse($request->tgl_keluar)->format('Y-m-d');
            $idBuah = Inventori::where('id_kategori', 3)
                ->orWhere('nama_barang', 'LIKE', '%(Buah Utuh)%')
                ->orWhere('nama_barang', 'LIKE', '%(Buah Prep)%')
                ->pluck('id')
                ->map(fn ($v) => (int) $v)
                ->all();

            $idBahanBakuForm = collect($request->id_inventori)
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->reject(fn ($v) => in_array($v, $idBuah, true))
                ->values()
                ->all();
            $detailLama = laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
                ->whereDate('tgl_keluar', $tglRequest)
                ->whereNotIn('id_inventori', $idBuah)
                ->when(!empty($idBahanBakuForm), fn ($q) => $q->whereIn('id_inventori', $idBahanBakuForm))
                ->get();

            foreach ($detailLama as $lama) {
                $qtyLama = (float) ($lama->stok_keluar ?? 0);

                if ($lama->id_inventori && $qtyLama > 0) {
                    $invLama = Inventori::lockForUpdate()->find($lama->id_inventori);
                    if ($invLama) {
                        $invLama->update([
                            'stok' => (float) $invLama->stok + $qtyLama,
                        ]);
                    }
                }
            }

            if ($detailLama->isNotEmpty()) {
                laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
                    ->whereDate('tgl_keluar', $tglRequest)
                    ->whereNotIn('id_inventori', $idBuah)
                    ->when(!empty($idBahanBakuForm), fn ($q) => $q->whereIn('id_inventori', $idBahanBakuForm))
                    ->delete();
            }
            foreach ($request->id_inventori as $key => $idInv) {
                $idInvInt = $idInv ? (int) $idInv : 0;
                if (!$idInvInt || in_array($idInvInt, $idBuah, true)) {
                    continue;
                }

                $rawQty = isset($request->stok_keluar[$key]) ? str_replace(',', '.', $request->stok_keluar[$key]) : 0;
                $qtyBaru = is_numeric($rawQty) ? (float) $rawQty : 0.0;

                if ($qtyBaru <= 0) {
                    continue;
                }

                $inventori = Inventori::lockForUpdate()->find($idInvInt);
                if (!$inventori) {
                    continue;
                }

                $stokSekarang = (float) $inventori->stok;
                $stokAkhir = $stokSekarang - $qtyBaru;

                laporanStokHarianDetail::create([
                    'id_laporan_stok_harian' => $id,
                    'id_inventori' => $idInvInt,
                    'tgl_keluar' => $tglRequest,
                    'stok_keluar' => $qtyBaru,
                    'keluar_buah_utuh' => 0,
                    'buah_susut' => 0,
                    'buah_tidak_bisa_digunakan' => 0,
                    'buah_prep' => 0,
                    'buah_prep_rusak' => 0,
                    'stok_akhir' => $stokAkhir,
                ]);

                $inventori->update([
                    'stok' => $stokAkhir,
                ]);
            }

            DB::commit();
            Alert::toast('Laporan Pengeluaran Stok Harian Bahan Baku berhasil disimpan!', 'success');
            return redirect()->route('manager.laporanStokHarian.detail', ['id' => $id]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::toast('Gagal menyimpan laporan Pengeluaran Stok Bahan Baku: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }

    public function editLaporanPengeluaranStokHarianBahanBakuManager($id, $tanggal)
    {
        $laporanStokHarian = LaporanStokHarian::findOrFail($id);

        $inventori = Inventori::with('uom')
            ->where('id_kategori', '!=', 3)
            ->orderBy('id_kategori', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $idBahanBaku = $inventori->pluck('id')->toArray();
        $tanggalEdit = \Carbon\Carbon::parse($tanggal)->format('Y-m-d');

        $detailLaporan = laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
            ->whereDate('tgl_keluar', $tanggalEdit)
            ->whereIn('id_inventori', $idBahanBaku)
            ->get();

        return view('manager.editLaporanPengeluaranStokBahanBaku', [
            'laporanStokHarian' => $laporanStokHarian,
            'inventori'         => $inventori,
            'detailLaporan'     => $detailLaporan,
            'tanggal_edit'      => $tanggalEdit,
        ]);
    }

    public function simpanEditLaporanPengeluaranStokHarianBahanBakuManager(Request $request, $id, $tanggal)
    {
        $request->validate([
            'id_inventori' => 'required|array',
            'stok_keluar'  => 'required|array',
        ]);

        DB::beginTransaction();

        try {
            $tglKeluar = \Carbon\Carbon::parse($tanggal)->format('Y-m-d');

            $idBuah = Inventori::where('id_kategori', 3)
                ->orWhere('nama_barang', 'LIKE', '%(Buah Utuh)%')
                ->orWhere('nama_barang', 'LIKE', '%(Buah Prep)%')
                ->pluck('id')
                ->map(fn ($v) => (int) $v)
                ->all();

            $idBahanBakuForm = collect($request->id_inventori)
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->reject(fn ($v) => in_array($v, $idBuah, true))
                ->values()
                ->all();
            $dataLama = laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
                ->whereDate('tgl_keluar', $tglKeluar)
                ->whereNotIn('id_inventori', $idBuah)
                ->when(!empty($idBahanBakuForm), fn ($q) => $q->whereIn('id_inventori', $idBahanBakuForm))
                ->get();

            foreach ($dataLama as $lama) {
                $qtyLama = (float) ($lama->stok_keluar ?? 0);

                if ($lama->id_inventori && $qtyLama > 0) {
                    $inventoriMaster = Inventori::lockForUpdate()->find($lama->id_inventori);
                    if ($inventoriMaster) {
                        $inventoriMaster->update([
                            'stok' => (float) $inventoriMaster->stok + $qtyLama,
                        ]);
                    }
                }

                $lama->delete();
            }
            foreach ($request->id_inventori as $key => $idInv) {
                $idInvInt = $idInv ? (int) $idInv : 0;
                if (!$idInvInt || in_array($idInvInt, $idBuah, true)) {
                    continue;
                }

                $rawQty = isset($request->stok_keluar[$key]) ? str_replace(',', '.', $request->stok_keluar[$key]) : 0;
                $qtyBaru = is_numeric($rawQty) ? (float) $rawQty : 0.0;

                if ($qtyBaru <= 0) {
                    continue;
                }

                $inventoriMaster = Inventori::lockForUpdate()->find($idInvInt);
                if (!$inventoriMaster) {
                    continue;
                }

                $stokSekarang = (float) $inventoriMaster->stok;
                $stokAkhir = $stokSekarang - $qtyBaru;

                laporanStokHarianDetail::create([
                    'id_laporan_stok_harian' => $id,
                    'id_inventori' => $idInvInt,
                    'tgl_keluar' => $tglKeluar,
                    'stok_keluar' => $qtyBaru,
                    'keluar_buah_utuh' => 0,
                    'buah_susut' => 0,
                    'buah_tidak_bisa_digunakan' => 0,
                    'buah_prep' => 0,
                    'buah_prep_rusak' => 0,
                    'stok_akhir' => $stokAkhir,
                ]);

                $inventoriMaster->update([
                    'stok' => $stokAkhir,
                ]);
            }

            DB::commit();
            Alert::toast('Data Laporan Bahan Baku Berhasil Diperbarui!', 'success');
            return redirect()->route('manager.laporanStokHarian.detail', ['id' => $id]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::toast('Gagal update data: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }

    public function tambahLaporanPengeluaranStokHarianBuahManager($id)
    {
        $laporanStokHarian = laporanStokHarian::findOrFail($id);
        $uom = uom::all();
        $kategori = Kategori::all();
        $inventori = Inventori::with('uom')->get();
        $inventoriBuah = Inventori::where('id_kategori', 3)->get();

        return view('manager.tambahLaporanPengeluaranStokBuah', compact('inventori','inventoriBuah','uom','laporanStokHarian'));
    }

    public function simpanTambahLaporanPengeluaranStokHarianBuahManager(Request $request, $id)
    {
        $request->validate([
            'tgl_keluar' => 'required|date',
            'utuh' => 'nullable|array',
            'prep' => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {
            $tglKeluar = \Carbon\Carbon::parse($request->tgl_keluar)->format('Y-m-d');

            $idUtuhForm = collect($request->input('utuh', []))
                ->pluck('id_inventori')
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $idPrepForm = collect($request->input('prep', []))
                ->pluck('id_inventori')
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $idBuahMaster = Inventori::where('id_kategori', 3)
                ->where(function ($q) {
                    $q->where('nama_barang', 'LIKE', '%(Buah Utuh)%')
                    ->orWhere('nama_barang', 'LIKE', '%(Buah Prep)%');
                })
                ->pluck('id')
                ->map(fn ($v) => (int) $v)
                ->all();

            $targetIdBuah = array_values(array_unique(array_merge($idUtuhForm, $idPrepForm, $idBuahMaster)));

            $detailLama = laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
                ->whereDate('tgl_keluar', $tglKeluar)
                ->whereIn('id_inventori', $targetIdBuah)
                ->where(function ($q) {
                    $q->whereNull('stok_keluar')->orWhere('stok_keluar', '<=', 0);
                })
                ->get();

            foreach ($detailLama as $lama) {
                if (!$lama->id_inventori) {
                    continue;
                }

                $invLama = Inventori::lockForUpdate()->find($lama->id_inventori);
                if (!$invLama) {
                    continue;
                }

                $susutLama = (float) ($lama->buah_susut ?? 0);
                $utuhLama = (float) ($lama->keluar_buah_utuh ?? 0);
                $rusakLama = (float) ($lama->buah_tidak_bisa_digunakan ?? 0);
                $prepLama = (float) ($lama->buah_prep ?? 0);

                $stokDipulihkan = (float) $invLama->stok;

                if ($susutLama > 0 || $utuhLama > 0 || $rusakLama > 0) {
                    $stokDipulihkan += ($susutLama + $utuhLama + $rusakLama);
                }

                if ($prepLama > 0) {
                    $stokDipulihkan -= $prepLama;
                }

                $invLama->update([
                    'stok' => $stokDipulihkan,
                ]);
            }

            if ($detailLama->isNotEmpty()) {
                laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
                    ->whereDate('tgl_keluar', $tglKeluar)
                    ->whereIn('id_inventori', $targetIdBuah)
                    ->where(function ($q) {
                        $q->whereNull('stok_keluar')->orWhere('stok_keluar', '<=', 0);
                    })
                    ->delete();
            }

            foreach ($request->input('utuh', []) as $row) {
                $idInv = $row['id_inventori'] ?? null;
                if (!$idInv) {
                    continue;
                }

                $inventoriMaster = Inventori::lockForUpdate()->find($idInv);
                if (!$inventoriMaster) {
                    continue;
                }

                $rawSusut = isset($row['buah_susut']) ? str_replace(',', '.', $row['buah_susut']) : 0;
                $rawUtuh  = isset($row['keluar_buah_utuh']) ? str_replace(',', '.', $row['keluar_buah_utuh']) : 0;
                $rawRusak = isset($row['buah_tidak_bisa_digunakan']) ? str_replace(',', '.', $row['buah_tidak_bisa_digunakan']) : 0;

                $susut = is_numeric($rawSusut) ? (float) $rawSusut : 0.0;
                $utuh  = is_numeric($rawUtuh) ? (float) $rawUtuh : 0.0;
                $rusak = is_numeric($rawRusak) ? (float) $rawRusak : 0.0;

                $stokAkhir = (float) $inventoriMaster->stok - ($susut + $utuh + $rusak);

                laporanStokHarianDetail::create([
                    'id_laporan_stok_harian' => $id,
                    'id_inventori' => $idInv,
                    'tgl_keluar' => $tglKeluar,
                    'stok_keluar' => 0,
                    'keluar_buah_utuh' => $utuh,
                    'buah_susut' => $susut,
                    'buah_tidak_bisa_digunakan' => $rusak,
                    'buah_prep' => 0,
                    'buah_prep_rusak' => 0,
                    'stok_akhir' => $stokAkhir,
                ]);

                $inventoriMaster->update([
                    'stok' => $stokAkhir,
                ]);
            }

            foreach ($request->input('prep', []) as $row) {
                $idInv = $row['id_inventori'] ?? null;
                if (!$idInv) {
                    continue;
                }

                $inventoriMaster = Inventori::lockForUpdate()->find($idInv);
                if (!$inventoriMaster) {
                    continue;
                }

                $rawPrep      = isset($row['buah_prep']) ? str_replace(',', '.', $row['buah_prep']) : 0;
                $rawPrepRusak = isset($row['buah_prep_rusak']) ? str_replace(',', '.', $row['buah_prep_rusak']) : 0;

                $prep      = is_numeric($rawPrep) ? (float) $rawPrep : 0.0;
                $prepRusak = is_numeric($rawPrepRusak) ? (float) $rawPrepRusak : 0.0;

                $stokAkhir = (float) $inventoriMaster->stok + $prep;

                laporanStokHarianDetail::create([
                    'id_laporan_stok_harian' => $id,
                    'id_inventori' => $idInv,
                    'tgl_keluar' => $tglKeluar,
                    'stok_keluar' => 0,
                    'keluar_buah_utuh' => 0,
                    'buah_susut' => 0,
                    'buah_tidak_bisa_digunakan' => 0,
                    'buah_prep' => $prep,
                    'buah_prep_rusak' => $prepRusak,
                    'stok_akhir' => $stokAkhir,
                ]);

                $inventoriMaster->update([
                    'stok' => $stokAkhir,
                ]);
            }

            DB::commit();
            Alert::toast('Laporan Pengeluaran Buah Berhasil disimpan!', 'success');
            return redirect()->route('manager.laporanStokHarian.detail', ['id' => $id]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::toast('Gagal menyimpan laporan Pengeluaran Buah: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }

    public function editLaporanPengeluaranStokHarianBuahManager($id, $tanggal)
    {
        $laporanStokHarian = LaporanStokHarian::findOrFail($id);

        $inventori = Inventori::with('uom')
            ->where('id_kategori', 3)
            ->orderBy('id', 'asc')
            ->get();

        $inventoriBuah = $inventori->filter(function ($item) {
            $nama = strtolower($item->nama_barang ?? '');
            return str_contains($nama, 'buah utuh') || str_contains($nama, 'buah prep');
        })->values();

        $idBuah = $inventoriBuah->pluck('id')->toArray();
        $tanggalEdit = \Carbon\Carbon::parse($tanggal)->format('Y-m-d');

        $detailLaporan = laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
            ->whereDate('tgl_keluar', $tanggalEdit)
            ->whereIn('id_inventori', $idBuah)
            ->get();

        return view('manager.editLaporanPengeluaranStokBuah', [
            'laporanStokHarian' => $laporanStokHarian,
            'inventori'         => $inventori,
            'inventoriBuah'     => $inventoriBuah,
            'detailLaporan'     => $detailLaporan,
            'tanggal_edit'      => $tanggalEdit,
        ]);
    }

    public function simpanEditLaporanPengeluaranStokHarianBuahManager(Request $request, $id, $tanggal)
    {
        $request->validate([
            'utuh' => 'nullable|array',
            'prep' => 'nullable|array',
        ]);

        DB::beginTransaction();

        try {
            $tglRequest = \Carbon\Carbon::parse($tanggal)->format('Y-m-d');

            $idUtuhForm = collect($request->input('utuh', []))
                ->pluck('id_inventori')
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $idPrepForm = collect($request->input('prep', []))
                ->pluck('id_inventori')
                ->filter()
                ->map(fn ($v) => (int) $v)
                ->all();

            $idBuahMaster = Inventori::where('id_kategori', 3)
                ->where(function ($q) {
                    $q->where('nama_barang', 'LIKE', '%(Buah Utuh)%')
                    ->orWhere('nama_barang', 'LIKE', '%(Buah Prep)%');
                })
                ->pluck('id')
                ->map(fn ($v) => (int) $v)
                ->all();

            $targetIdBuah = array_values(array_unique(array_merge($idUtuhForm, $idPrepForm, $idBuahMaster)));

            $dataLama = laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
                ->whereDate('tgl_keluar', $tglRequest)
                ->when(!empty($targetIdBuah), fn ($q) => $q->whereIn('id_inventori', $targetIdBuah))
                ->where(function ($q) {
                    $q->whereNull('stok_keluar')->orWhere('stok_keluar', '<=', 0);
                })
                ->get();

            foreach ($dataLama as $lama) {
                if (!$lama->id_inventori) {
                    continue;
                }

                $invLama = Inventori::lockForUpdate()->find($lama->id_inventori);
                if (!$invLama) {
                    continue;
                }

                $susutLama = (float) ($lama->buah_susut ?? 0);
                $utuhLama = (float) ($lama->keluar_buah_utuh ?? 0);
                $rusakLama = (float) ($lama->buah_tidak_bisa_digunakan ?? 0);
                $prepLama = (float) ($lama->buah_prep ?? 0);

                $stokDipulihkan = (float) $invLama->stok;

                if ($susutLama > 0 || $utuhLama > 0 || $rusakLama > 0) {
                    $stokDipulihkan += ($susutLama + $utuhLama + $rusakLama);
                }

                if ($prepLama > 0) {
                    $stokDipulihkan -= $prepLama;
                }

                $invLama->update([
                    'stok' => $stokDipulihkan,
                ]);
            }

            if ($dataLama->isNotEmpty()) {
                laporanStokHarianDetail::where('id_laporan_stok_harian', $id)
                    ->whereDate('tgl_keluar', $tglRequest)
                    ->when(!empty($targetIdBuah), fn ($q) => $q->whereIn('id_inventori', $targetIdBuah))
                    ->where(function ($q) {
                        $q->whereNull('stok_keluar')->orWhere('stok_keluar', '<=', 0);
                    })
                    ->delete();
            }

            foreach ($request->input('utuh', []) as $row) {
                $idInv = $row['id_inventori'] ?? null;
                if (!$idInv) {
                    continue;
                }

                $inventoriMaster = Inventori::lockForUpdate()->find($idInv);
                if (!$inventoriMaster) {
                    continue;
                }

                $rawSusut = isset($row['buah_susut']) ? str_replace(',', '.', $row['buah_susut']) : 0;
                $rawUtuh  = isset($row['keluar_buah_utuh']) ? str_replace(',', '.', $row['keluar_buah_utuh']) : 0;
                $rawRusak = isset($row['buah_tidak_bisa_digunakan']) ? str_replace(',', '.', $row['buah_tidak_bisa_digunakan']) : 0;

                $susut = is_numeric($rawSusut) ? (float) $rawSusut : 0.0;
                $utuh  = is_numeric($rawUtuh) ? (float) $rawUtuh : 0.0;
                $rusak = is_numeric($rawRusak) ? (float) $rawRusak : 0.0;

                $stokAkhir = (float) $inventoriMaster->stok - ($susut + $utuh + $rusak);

                laporanStokHarianDetail::create([
                    'id_laporan_stok_harian' => $id,
                    'id_inventori' => $idInv,
                    'tgl_keluar' => $tglRequest,
                    'stok_keluar' => 0,
                    'keluar_buah_utuh' => $utuh,
                    'buah_susut' => $susut,
                    'buah_tidak_bisa_digunakan' => $rusak,
                    'buah_prep' => 0,
                    'buah_prep_rusak' => 0,
                    'stok_akhir' => $stokAkhir,
                ]);

                $inventoriMaster->update([
                    'stok' => $stokAkhir,
                ]);
            }

            foreach ($request->input('prep', []) as $row) {
                $idInv = $row['id_inventori'] ?? null;
                if (!$idInv) {
                    continue;
                }

                $inventoriMaster = Inventori::lockForUpdate()->find($idInv);
                if (!$inventoriMaster) {
                    continue;
                }

                $rawPrep      = isset($row['buah_prep']) ? str_replace(',', '.', $row['buah_prep']) : 0;
                $rawPrepRusak = isset($row['buah_prep_rusak']) ? str_replace(',', '.', $row['buah_prep_rusak']) : 0;

                $prep      = is_numeric($rawPrep) ? (float) $rawPrep : 0.0;
                $prepRusak = is_numeric($rawPrepRusak) ? (float) $rawPrepRusak : 0.0;

                $stokAkhir = (float) $inventoriMaster->stok + $prep;

                laporanStokHarianDetail::create([
                    'id_laporan_stok_harian' => $id,
                    'id_inventori' => $idInv,
                    'tgl_keluar' => $tglRequest,
                    'stok_keluar' => 0,
                    'keluar_buah_utuh' => 0,
                    'buah_susut' => 0,
                    'buah_tidak_bisa_digunakan' => 0,
                    'buah_prep' => $prep,
                    'buah_prep_rusak' => $prepRusak,
                    'stok_akhir' => $stokAkhir,
                ]);

                $inventoriMaster->update([
                    'stok' => $stokAkhir,
                ]);
            }

            DB::commit();
            Alert::toast('Laporan Pengeluaran Buah Berhasil Diperbarui!', 'success');
            return redirect()->route('manager.laporanStokHarian.detail', ['id' => $id]);

        } catch (\Throwable $e) {
            DB::rollBack();
            Alert::toast('Gagal update laporan Buah: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }
    public function laporanPenjualanHarianManager()
    {
        $laporanPenjualanHarian = laporanPenjualanHarian::with('details.menu')
        ->orderBy('tgl_laporan_penjualan', 'desc')
        ->orderBy('id', 'desc')
        ->paginate(30);
        $kategoriMenu = kategoriMenu::all();
        return view('manager.laporanPenjualanHarian', compact('laporanPenjualanHarian', 'kategoriMenu'));
    }

    public function detailLaporanPenjualanHarianManager($id)
    {
        $laporanPenjualanHarian = laporanPenjualanHarian::with('details.menu')->findOrFail($id);
        $menu = menu::with('kategori')->orderBy('id_kategori')->get();
        $menuPerKategori = $menu->groupBy(function ($item) {
            return $item->kategori?->nama_kategori ?? 'Tanpa Kategori';
        });
        return view('manager.detailLaporanPenjualanHarian', compact('laporanPenjualanHarian', 'menu', 'menuPerKategori'));
    }
}
