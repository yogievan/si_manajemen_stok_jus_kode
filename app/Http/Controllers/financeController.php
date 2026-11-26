<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\uom;
use App\Models\inventori;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Redirect;
use App\Models\permintaanBahanBaku;
use App\Models\permintaanBahanBakuDetail;
use App\Models\kedatanganBahanBaku;
use App\Models\kedatanganBahanBakuDetail;
use App\Models\laporanStokHarian;
use App\Models\laporanStokHarianDetail;
use App\Models\KategoriMenu;
use App\Models\menu;
use App\Models\resepMenuDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class financeController extends Controller
{
    public function dashboardFinance()
    {
        return view('finance.dasboard');
    }

    public function inventoriFinance()
    {
        $inventori = inventori::orderBy('id_kategori', 'asc')->orderBy('id', 'asc')->get();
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
        return view('finance.inventori',compact('kategori', 'colorMap', 'inventori', 'uom'));
    }
    public function tambahInventoriFinance(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_kategori' => 'required|integer',
            'id_uom' => 'required|integer',
            'stok' => 'nullable|integer',
            'lead_time' => 'nullable|integer',
            'average_daily_usage' => 'nullable|integer',
            'safety_stock' => 'nullable|integer',
            'reorder_point' => 'nullable|integer',
        ]);
        inventori::create([
            'nama_barang' => $request->nama_barang,
            'id_kategori' => $request->id_kategori,
            'stok' => $request->stok,
            'lead_time' => $request->lead_time,
            'average_daily_usage' => $request->average_daily_usage,
            'safety_stock' => $request->safety_stock,
            'reorder_point' => $request->reorder_point,
            'id_uom' => $request->id_uom,
        ]);
        Alert::toast('Bahan Baku Berhasil ditambahakan!','success');
        return redirect()->route('finance.inventori');
    }
    public function editInventoriFinance(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'id_kategori' => 'required|integer',
            'id_uom' => 'required|integer',
            'stok' => 'nullable|integer',
            'lead_time' => 'nullable|integer',
            'average_daily_usage' => 'nullable|integer',
            'safety_stock' => 'nullable|integer',
            'reorder_point' => 'nullable|integer',
        ]);
        $item = inventori::findOrFail($request->id);

        $item->update([
            'nama_barang' => $request->nama_barang,
            'id_kategori' => $request->id_kategori,
            'stok' => $request->stok,
            'lead_time' => $request->lead_time,
            'average_daily_usage' => $request->average_daily_usage,
            'safety_stock' => $request->safety_stock,
            'reorder_point' => $request->reorder_point,
            'id_uom' => $request->id_uom,
        ]);

        Alert::toast('Bahan Baku Berhasil diperbarui','success');
        return redirect()->route('finance.inventori');
    }
    public function hapusInventoriFinance($id)
    {
        $inventori = inventori::findOrFail($id);
        $inventori->delete();
        Alert::toast('Bahan Baku Berhasil dihapus!','success');
        return redirect()->route('finance.inventori');
    }

    public function laporanPermintaanBahanBakuFinance()
    {
        $permintaanBahanBaku = permintaanBahanBaku::orderBy('id', 'desc')->get();
        return view('finance.laporanPermintaanBahanBaku', compact('permintaanBahanBaku'));
    }
    public function detailLaporanPermintaanBahanBakuFinance($id)
    {
        $uom = uom::all();
        $inventori = inventori::with('uom')->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $id)->get();
        return view('finance.detailLaporanPermintaanBahanBaku', compact('permintaanBahanBaku', 'permintaanBahanBakuDetail', 'inventori', 'uom'));
    }
    public function validasiLaporanPermintaanBahanBakuFinance($id)
    {
        $uom = uom::all();
        $inventori = inventori::with('uom')->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $id)->get();
        return view('finance.validasiLaporanPermintaanBahanBaku', compact('inventori', 'uom', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }
    public function simpanValidasiLaporanPermintaanBahanBakuFinance(Request $request, $id)
    {
        $request->validate([
            'status_finance' => 'required|array',
            'status_finance.*' => 'required',
            'qty_approve' => 'required|array',
            'qty_approve.*' => 'required|numeric|min:0',
        ]);
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $permintaanBahanBaku->update([
            'approved_at' => now(),
        ]);

        foreach ($request->id_detail as $key => $detailId) {
            $detail = PermintaanBahanBakuDetail::find($detailId);
            if ($detail) {
                $detail->qty_approve = $request->qty_approve[$key];
                $detail->status_finance = $request->status_finance[$key];
                $detail->keterangan_finance = $request->keterangan_finance[$key] ?? null;
                $detail->save();
            }

        }
        Alert::toast('Validasi Pengajuan Permintaan Bahan Baku Berhasil!','success');
        return redirect()->route('finance.laporanPermintaanBahanBaku');
    }

    public function laporanKedatanganBahanBakuFinance()
    {
        $kedatanganBahanBaku = kedatanganBahanBaku::orderBy('id', 'desc')->get();
        return view('finance.laporanKedatanganBahanBaku', compact('kedatanganBahanBaku'));
    }
    public function detailLaporanKedatanganBahanBakuFinance($id)
    {
       $uom = uom::all();
        $inventori = Inventori::with('uom')->get();
        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $kedatanganBahanBakuDetail = kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $id)->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($kedatanganBahanBaku->id_request);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $kedatanganBahanBaku->id_request)->get();
        return view('finance.detailLaporanKedatanganBahanBaku', compact('inventori', 'uom', 'kedatanganBahanBaku', 'kedatanganBahanBakuDetail', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }
    public function validasiLaporanKedatanganBahanBakuFinance($id)
    {
        $uom = uom::all();
        $inventori = inventori::with('uom')->get();
        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $kedatanganBahanBakuDetail = kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $id)->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($kedatanganBahanBaku->id_request);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $kedatanganBahanBaku->id_request)->get();
        return view('finance.validasiLaporanKedatanganBahanBaku', compact('inventori', 'uom', 'kedatanganBahanBaku', 'kedatanganBahanBakuDetail', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }
    public function simpanValidasiLaporanKedatanganBahanBakuFinance(Request $request, $id)
    {
        $request->validate([
            'id_detail' => 'required|array',
            'status_finance' => 'required|array',
            'status_finance.*' => 'required|string',
            'confirm_finance' => 'nullable|array',
            'confirm_finance.*' => 'nullable|string',
        ]);
        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $kedatanganBahanBaku->update([
            'approved_at' => now(),
        ]);

        foreach ($request->id_detail as $key => $detailId) {
            $detail = kedatanganBahanBakuDetail::find($detailId);
            if ($detail) {
                $detail->status_finance = $request->status_finance[$key];
                $detail->confirm_finance = $request->confirm_finance[$key] ?? null;
                $detail->save();
            }
        }
        Alert::toast('Validasi Laporan Kedatangan Bahan Baku Berhasil!','success');
        return redirect()->route('finance.laporanKedatanganBahanBaku');
    }
    public function laporanStokHarianFinance()
    {
        $laporanStokHarian = laporanStokHarian::orderBy('id', 'desc')->get();
        return view('finance.laporanStokHarian', compact('laporanStokHarian'));
    }
    public function tambahLaporanStokHarianFinance(request $request)
    {
        $laporanStokHarian = laporanStokHarian::orderBy('id', 'desc')->get();
        laporanStokHarian::create([
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'status_manager' => 'Pending',
            'confirm_finance' => 'Pending',
        ]);
        Alert::toast('Laporan Stok Harian Berhasil ditambahkan!','success');
        return redirect()->route('finance.laporanStokHarian');
    }
    public function detailLaporanStokHarianFinance($id)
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

        return view('finance.detailLaporanStokHarian', compact('laporanStokHarian','inventori','kategori','colorMap','uom','jumlahHari','dataStok','dataKedatangan'
        ));
    }

    public function laporanPenjualanHarianFinance()
    {
        return view('finance.laporanPenjualanHarian');
    }
    public function laporanStokOpnameFinance()
    {
        return view('finance.laporanStokOpname');
    }

    public function pengaturanKategoriUom()
    {
        $kategoriUom = uom::all();
        return view('finance.pengaturanKategoriUom', compact('kategoriUom'));
    }
    public function pengaturanKategoriMenu()
    {
        $kategoriMenu = KategoriMenu::all();
        return view('finance.pengaturanKategoriMenu', compact('kategoriMenu'));
    }

    public function pengaturanMenu()
    {
        $menu = menu::orderBy('id_kategori', 'asc')->orderBy('id', 'asc')->get();
        $kategoriMenu = KategoriMenu::all();
        $inventori = inventori::all();
        $detailResep = resepMenuDetail::all();
        $uom = uom::all();
        return view('finance.pengaturanDaftarMenu', compact('menu', 'kategoriMenu', 'inventori', 'detailResep', 'uom'));
    }
    public function tambahMenu(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required|string|max:255',
            'id_kategori' => 'required|integer',
        ]);

        menu::create([
            'nama_menu' => $request->nama_menu,
            'id_kategori' => $request->id_kategori,
        ]);

        Alert::toast('Menu Berhasil ditambahakan!','success');
        return redirect()->route('finance.pengaturanMenu');
    }
    public function hapusMenu($id)
    {
        $menu = menu::findOrFail($id);
        $menu->delete();
        Alert::toast('Menu Berhasil dihapus!','success');
        return redirect()->route('finance.pengaturanMenu');
    }

    public function tambahResepMenu(Request $request)
    {
        $validated = $request->validate([
            'id_menu' => ['required', 'integer', 'exists:menu,id'],
            'id_inventori' => ['required', 'array', 'min:1'],
            'id_inventori.*' => ['required', 'integer', 'distinct', 'exists:inventori,id'],
            'qty' => ['required', 'array', 'min:1'],
            'qty.*' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
        ]);

        if (count($validated['id_inventori']) !== count($validated['qty'])) {
            return back()
                ->withInput()
                ->with('error', 'Jumlah data bahan baku dan qty tidak sesuai.');
        }

        try {
            DB::transaction(function () use ($validated) {
                $now = now();
                DB::table('detail_resep_menu')
                    ->where('id_menu', $validated['id_menu'])
                    ->delete();

                $rows = [];
                foreach ($validated['id_inventori'] as $index => $idInventori) {
                    $rows[] = [
                        'id_menu' => $validated['id_menu'],
                        'id_inventori' => $idInventori,
                        'qty' => round((float) $validated['qty'][$index], 3),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                DB::table('detail_resep_menu')->insert($rows);
            });

            Alert::toast('Resep Menu Berhasil Diperbarui!', 'success');
            return redirect()->back();
        } catch (\Throwable $e) {
            Alert::toast('Gagal menyimpan resep: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }
}
