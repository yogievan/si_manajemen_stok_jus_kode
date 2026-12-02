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
use App\Models\laporanPenjualanHarian;
use App\Models\laporanPenjualanHarianDetail;
use App\Models\LaporanStokOpname;
use App\Models\LaporanStokOpnameDetail;
use App\Models\kategoriMenu;
use App\Models\menu;
use App\Models\resepMenuDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class inventoryControlController extends Controller
{
    public function dashboardInventoryControl()
    {
        return view('inventoryControl.dasboard');
    }

    public function inventoriInventoryControl()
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
        return view('inventoryControl.inventori',compact('kategori', 'colorMap', 'inventori', 'uom'));
    }
    public function tambahInventoriInventoryControl(Request $request)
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
        return redirect()->route('inventoryControl.inventori');
    }
    public function editInventoriInventoryControl(Request $request)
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
        return redirect()->route('inventoryControl.inventori');
    }
    public function hapusInventoriInventoryControl($id)
    {
        $inventori = inventori::findOrFail($id);
        $inventori->delete();
        Alert::toast('Bahan Baku Berhasil dihapus!','success');
        return redirect()->route('inventoryControl.inventori');
    }

    public function laporanPermintaanBahanBakuInventoryControl()
    {
        $permintaanBahanBaku = permintaanBahanBaku::orderBy('id', 'desc')->paginate(15);
        return view('inventoryControl.laporanPermintaanBahanBaku', compact('permintaanBahanBaku'));
    }
    public function detailLaporanPermintaanBahanBakuInventoryControl($id)
    {
        $uom = uom::all();
        $inventori = inventori::with('uom')->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $id)->get();
        return view('inventoryControl.detailLaporanPermintaanBahanBaku', compact('permintaanBahanBaku', 'permintaanBahanBakuDetail', 'inventori', 'uom'));
    }
    public function validasiLaporanPermintaanBahanBakuInventoryControl($id)
    {
        $uom = uom::all();
        $inventori = inventori::with('uom')->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($id);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $id)->get();
        return view('inventoryControl.validasiLaporanPermintaanBahanBaku', compact('inventori', 'uom', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }
    public function simpanValidasiLaporanPermintaanBahanBakuInventoryControl(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|array',
            'status.*' => 'required',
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
                $detail->status = $request->status[$key];
                $detail->keterangan_purchasing = $request->keterangan_purchasing[$key] ?? null;
                $detail->save();
            }

        }
        Alert::toast('Validasi Pengajuan Permintaan Bahan Baku Berhasil!','success');
        return redirect()->route('inventoryControl.laporanPermintaanBahanBaku');
    }

    public function laporanKedatanganBahanBakuInventoryControl()
    {
        $kedatanganBahanBaku = kedatanganBahanBaku::orderBy('id', 'desc')->paginate(15);
        return view('inventoryControl.laporanKedatanganBahanBaku', compact('kedatanganBahanBaku'));
    }
    public function detailLaporanKedatanganBahanBakuInventoryControl($id)
    {
       $uom = uom::all();
        $inventori = Inventori::with('uom')->get();
        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $kedatanganBahanBakuDetail = kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $id)->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($kedatanganBahanBaku->id_request);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $kedatanganBahanBaku->id_request)->get();
        return view('inventoryControl.detailLaporanKedatanganBahanBaku', compact('inventori', 'uom', 'kedatanganBahanBaku', 'kedatanganBahanBakuDetail', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }
    public function validasiLaporanKedatanganBahanBakuInventoryControl($id)
    {
        $uom = uom::all();
        $inventori = inventori::with('uom')->get();
        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $kedatanganBahanBakuDetail = kedatanganBahanBakuDetail::where('id_laporan_kedatangan', $id)->get();
        $permintaanBahanBaku = permintaanBahanBaku::findOrFail($kedatanganBahanBaku->id_request);
        $permintaanBahanBakuDetail = permintaanBahanBakuDetail::where('id_laporan_permintaan', $kedatanganBahanBaku->id_request)->get();
        return view('inventoryControl.validasiLaporanKedatanganBahanBaku', compact('inventori', 'uom', 'kedatanganBahanBaku', 'kedatanganBahanBakuDetail', 'permintaanBahanBaku', 'permintaanBahanBakuDetail'));
    }
    public function simpanValidasiLaporanKedatanganBahanBakuInventoryControl(Request $request, $id)
    {
        $request->validate([
            'id_detail' => 'required|array',
            'status' => 'required|array',
            'status.*' => 'required|string',
            'confirm' => 'nullable|array',
            'confirm.*' => 'nullable|string',
        ]);
        $kedatanganBahanBaku = kedatanganBahanBaku::findOrFail($id);
        $kedatanganBahanBaku->update([
            'approved_at' => now(),
        ]);

        foreach ($request->id_detail as $key => $detailId) {
            $detail = kedatanganBahanBakuDetail::find($detailId);
            if ($detail) {
                $detail->status = $request->status[$key];
                $detail->confirm = $request->confirm[$key] ?? null;
                $detail->save();
            }
        }
        Alert::toast('Validasi Laporan Kedatangan Bahan Baku Berhasil!','success');
        return redirect()->route('inventoryControl.laporanKedatanganBahanBaku');
    }
    public function laporanStokHarianInventoryControl()
    {
        $laporanStokHarian = laporanStokHarian::orderBy('id', 'desc')->paginate(12);
        return view('inventoryControl.laporanStokHarian', compact('laporanStokHarian'));
    }
    public function tambahLaporanStokHarianInventoryControl(request $request)
    {
        $laporanStokHarian = laporanStokHarian::orderBy('id', 'desc')->get();
        laporanStokHarian::create([
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
        ]);
        Alert::toast('Laporan Stok Harian Berhasil ditambahkan!','success');
        return redirect()->route('inventoryControl.laporanStokHarian');
    }
    public function detailLaporanStokHarianInventoryControl($id)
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

        return view('inventoryControl.detailLaporanStokHarian', compact('laporanStokHarian','inventori','kategori','colorMap','uom','jumlahHari','dataStok','dataKedatangan'
        ));
    }

    public function hapusLaporanStokHarianInventoryControl($id)
    {
        $laporanStokHarian = laporanStokHarian::findOrFail($id);
        $laporanStokHarian->delete();
        Alert::toast('Laporan Stok Harian Berhasil dihapus!','success');
        return redirect()->route('inventoryControl.laporanStokHarian');
    }

    public function laporanPenjualanHarianInventoryControl()
    {
        $laporanPenjualanHarian = laporanPenjualanHarian::with('details.menu')
        ->orderBy('tgl_laporan_penjualan', 'desc')
        ->orderBy('id', 'desc')
        ->paginate(30);
        $kategoriMenu = kategoriMenu::all();
        return view('inventoryControl.laporanPenjualanHarian', compact('laporanPenjualanHarian', 'kategoriMenu'));
    }

    public function detailLaporanPenjualanHarianInventoryControl($id)
    {
        $laporanPenjualanHarian = laporanPenjualanHarian::with('details.menu')->findOrFail($id);
        $menu = menu::with('kategori')->orderBy('id_kategori')->get();
        $menuPerKategori = $menu->groupBy(function ($item) {
            return $item->kategori?->nama_kategori ?? 'Tanpa Kategori';
        });
        return view('inventoryControl.detailLaporanPenjualanHarian', compact('laporanPenjualanHarian', 'menu', 'menuPerKategori'));
    }

    public function tambahLaporanPenjualanHarianInventoryControl()
    {
        $menu = menu::with('kategori')->orderBy('id_kategori')->get();
        $menuPerKategori = $menu->groupBy(function ($item) {
            return $item->kategori?->nama_kategori ?? 'Tanpa Kategori';
        });
        return view('inventoryControl.tambahLaporanPenjualanHarian', compact('menu', 'menuPerKategori'));
    }

    public function simpanTambahLaporanPenjualanHarianInventoryControl(Request $request)
    {
        $validated = $request->validate([
            'tgl_laporan_penjualan' => ['required', 'string'],
            'id_menu' => ['required', 'array'],
            'id_menu.*' => ['required', 'integer'],
            'jumlah_terjual' => ['required', 'array'],
            'jumlah_terjual.*' => ['nullable', 'integer', 'min:0'],
        ]);

        try {
            $tgl = Carbon::parse($validated['tgl_laporan_penjualan'])->format('Y-m-d');
            $idsMenu = $validated['id_menu'];
            $jumlahTerjual = $validated['jumlah_terjual'];

            DB::transaction(function () use ($tgl, $idsMenu, $jumlahTerjual) {
                $laporan = laporanPenjualanHarian::create([
                    'tgl_laporan_penjualan' => $tgl,
                ]);
                $now = now();
                $rowsDetail = [];

                foreach ($idsMenu as $index => $idMenu) {
                    $rowsDetail[] = [
                        'id_laporan_penjualan' => $laporan->id,
                        'id_menu' => (int) $idMenu,
                        'jumlah_terjual' => (int) ($jumlahTerjual[$index] ?? 0),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($rowsDetail)) {
                    laporanPenjualanHarianDetail::insert($rowsDetail);
                }
            });

            Alert::toast('Laporan Penjualan Harian Berhasil ditambahkan!', 'success');
            return redirect()->route('inventoryControl.laporanPenjualanHarian');
        } catch (\Throwable $e) {
            Alert::toast('Gagal menyimpan laporan: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }

    public function editLaporanPenjualanHarianInventoryControl($id)
    {
        $laporanPenjualanHarian = laporanPenjualanHarian::with('details')->findOrFail($id);
        $tglEdit = Carbon::parse($laporanPenjualanHarian->tgl_laporan_penjualan)->format('Y-m-d');

        $menu = menu::with('kategori')->orderBy('id_kategori')->get();
        $menuPerKategori = $menu->groupBy(function ($item) {
            return $item->kategori?->nama_kategori ?? 'Tanpa Kategori';
        });

        return view('inventoryControl.editLaporanPenjualanHarian', compact('laporanPenjualanHarian', 'tglEdit', 'menu', 'menuPerKategori'));
    }

    public function simpanEditLaporanPenjualanHarianInventoryControl(Request $request, $id)
    {
        $validated = $request->validate([
            'tgl_laporan_penjualan' => ['required', 'string'],
            'id_menu' => ['required', 'array'],
            'id_menu.*' => ['required', 'integer'],
            'jumlah_terjual' => ['required', 'array'],
            'jumlah_terjual.*' => ['nullable', 'integer', 'min:0'],
        ]);

        try {
            $tgl = Carbon::parse($validated['tgl_laporan_penjualan'])->format('Y-m-d');
            $idsMenu = $validated['id_menu'];
            $jumlahTerjual = $validated['jumlah_terjual'];

            DB::transaction(function () use ($id, $tgl, $idsMenu, $jumlahTerjual) {
                $laporan = laporanPenjualanHarian::findOrFail($id);
                $laporan->update([
                    'tgl_laporan_penjualan' => $tgl,
                ]);
                laporanPenjualanHarianDetail::where('id_laporan_penjualan', $laporan->id)->delete();

                $now = now();
                $rowsDetail = [];

                foreach ($idsMenu as $index => $idMenu) {
                    $rowsDetail[] = [
                        'id_laporan_penjualan' => $laporan->id,
                        'id_menu' => (int) $idMenu,
                        'jumlah_terjual' => (int) ($jumlahTerjual[$index] ?? 0),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                if (!empty($rowsDetail)) {
                    laporanPenjualanHarianDetail::insert($rowsDetail);
                }
            });

            Alert::toast('Laporan Penjualan Harian Berhasil diperbarui!', 'success');
            return redirect()->route('inventoryControl.laporanPenjualanHarian');
        } catch (\Throwable $e) {
            Alert::toast('Gagal memperbarui laporan: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }

    public function hapusLaporanPenjualanHarianInventoryControl($id)
{
    $laporanPenjualanHarian = laporanPenjualanHarian::findOrFail($id);

    try {
        DB::transaction(function () use ($laporanPenjualanHarian) {
            laporanPenjualanHarianDetail::where('id_laporan_penjualan', $laporanPenjualanHarian->id)->delete();
            $laporanPenjualanHarian->delete();
        });

        Alert::toast('Laporan Penjualan Harian Berhasil dihapus!', 'success');
        return redirect()->route('inventoryControl.laporanStokHarian');
    } catch (\Throwable $e) {
        Alert::toast('Gagal menghapus laporan: ' . $e->getMessage(), 'error');
        return redirect()->back();
    }
}

    public function laporanStokOpnameInventoryControl()
    {
        $laporanStokOpname = LaporanStokOpname::orderBy('tgl_laporan_stok_opname', 'desc')->get();
        return view('inventoryControl.laporanStokOpname', compact('laporanStokOpname'));
    }

    public function tambahLaporanStokOpnameInventorycontrol(Request $request)
    {
        $request->validate([
            'tgl_laporan_stok_opname' => ['required', 'string'],
        ], [
            'tgl_laporan_stok_opname.required' => 'Tanggal laporan stok opname wajib diisi.',
        ]);

        try {
            $rawDate = trim($request->tgl_laporan_stok_opname);
            $tgl = preg_match('/^\d{2}-\d{2}-\d{4}$/', $rawDate)
                ? Carbon::createFromFormat('d-m-Y', $rawDate)->format('Y-m-d')
                : Carbon::parse($rawDate)->format('Y-m-d');

            LaporanStokOpname::create([
                'tgl_laporan_stok_opname' => $tgl,
                'status'                  => 'pending',
            ]);

            Alert::toast('Laporan Stok Opname Berhasil ditambahkan!', 'success');
            return redirect()->route('inventoryControl.laporanStokOpname');
        } catch (\Throwable $e) {
            Alert::toast('Gagal menyimpan laporan stok opname: ' . $e->getMessage(), 'error');
            return redirect()->back()->withInput();
        }
    }


    public function pengaturanKategoriMenu()
    {
        $kategoriMenu = kategoriMenu::all();
        return view('inventoryControl.pengaturanKategoriMenu', compact('kategoriMenu'));
    }
    public function tambahKategoriMenu(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        kategoriMenu::create([
            'nama_kategori' => $request->nama_kategori,
        ]);

        Alert::toast('Kategori Menu Berhasil ditambahakan!','success');
        return redirect()->route('inventoryControl.pengaturanKategoriMenu');
    }
    public function ubahKategoriMenu(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
        ]);

        $kategoriMenu = kategoriMenu::findOrFail($id);
        $kategoriMenu->update([
            'nama_kategori' => $request->nama_kategori,
        ]);

        Alert::toast('Kategori Menu Berhasil diperbarui!','success');
        return redirect()->route('inventoryControl.pengaturanKategoriMenu');
    }
    public function hapusKategoriMenu($id)
    {
        $kategoriMenu = kategoriMenu::findOrFail($id);
        $kategoriMenu->delete();
        Alert::toast('Kategori Menu Berhasil dihapus!','success');
        return redirect()->route('inventoryControl.pengaturanKategoriMenu');
    }

    public function pengaturanMenu()
    {
        $menu = menu::orderBy('id_kategori', 'asc')->orderBy('id', 'asc')->get();
        $kategoriMenu = kategoriMenu::all();
        $inventori = inventori::all();
        $detailResep = resepMenuDetail::all();
        $uom = uom::all();
        return view('inventoryControl.pengaturanDaftarMenu', compact('menu', 'kategoriMenu', 'inventori', 'detailResep', 'uom'));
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
        return redirect()->route('inventoryControl.pengaturanMenu');
    }
    public function hapusMenu($id)
    {
        $menu = menu::findOrFail($id);
        $menu->delete();
        Alert::toast('Menu Berhasil dihapus!','success');
        return redirect()->route('inventoryControl.pengaturanMenu');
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
