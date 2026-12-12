<?php

use App\Http\Controllers\authController;
use App\Http\Controllers\inventoryControlController;
use App\Http\Controllers\storeManagerController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [authController::class, 'loginView'])->name('login');
Route::post('/autentikasi/akunPengguna', [authController::class, 'autentikasiAkunPengguna'])->name('autentikasi.akunPengguna');
Route::post('/logout', [authController::class, 'logout'])->name('logout')->middleware('auth');

// Inventory Control Routes
Route::middleware(['auth', 'jabatan:inventoryControl'])->group(function () {
    Route::get('/inventoryControl/dashboard', [inventoryControlController::class, 'dashboardInventoryControl'])->name('inventoryControl.dashboard');

    Route::get('/inventoryControl/inventori', [inventoryControlController::class, 'inventoriInventoryControl'])->name('inventoryControl.inventori');
    Route::post('/inventoryControl/inventori/tambah', [inventoryControlController::class, 'tambahInventoriInventoryControl'])->name('inventoryControl.inventori.tambah');
    Route::delete('/inventoryControl/inventori/hapus-{id}', [inventoryControlController::class, 'hapusInventoriInventoryControl'])->name('inventoryControl.inventori.hapus');
    Route::post('/inventoryControl/inventori/edit', [inventoryControlController::class, 'editInventoriInventoryControl'])->name('inventoryControl.inventori.edit');

    Route::get('/inventoryControl/laporanpermintaanbahanbaku', [inventoryControlController::class, 'laporanPermintaanBahanBakuInventoryControl'])->name('inventoryControl.laporanPermintaanBahanBaku');
    Route::get('/inventoryControl/laporanpermintaanbahanbaku/detail/{id}', [inventoryControlController::class, 'detailLaporanPermintaanBahanBakuInventoryControl'])->name('inventoryControl.laporanPermintaanBahanBaku.detail');
    Route::get('/inventoryControl/laporanpermintaanbahanbaku/validasi/{id}', [inventoryControlController::class, 'validasiLaporanPermintaanBahanBakuInventoryControl'])->name('inventoryControl.laporanPermintaanBahanBaku.validasi');
    Route::put('/inventoryControl/laporanpermintaanbahanbaku/validasi/{id}/simpan', [inventoryControlController::class, 'simpanValidasiLaporanPermintaanBahanBakuInventoryControl'])->name('inventoryControl.laporanPermintaanBahanBaku.validasi.simpan');

    Route::get('/inventoryControl/laporankedatanganbahanbaku', [inventoryControlController::class, 'laporanKedatanganBahanBakuInventoryControl'])->name('inventoryControl.laporanKedatanganBahanBaku');
    Route::get('/inventoryControl/laporankedatanganbahanbaku/detail/{id}', [inventoryControlController::class, 'detailLaporanKedatanganBahanBakuInventoryControl'])->name('inventoryControl.laporanKedatanganBahanBaku.detail');
    Route::get('/inventoryControl/laporankedatanganbahanbaku/validasi/{id}', [inventoryControlController::class, 'validasiLaporanKedatanganBahanBakuInventoryControl'])->name('inventoryControl.laporanKedatanganBahanBaku.validasi');
    Route::put('/inventoryControl/laporankedatanganbahanbaku/validasi/{id}/simpan', [inventoryControlController::class, 'simpanValidasiLaporanKedatanganBahanBakuInventoryControl'])->name('inventoryControl.laporanKedatanganBahanBaku.validasi.simpan');

    Route::get('/inventoryControl/laporanpenjualanharian', [inventoryControlController::class, 'laporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian');
    Route::get('/inventoryControl/laporanpenjualanharian/detail/{id}', [inventoryControlController::class, 'detailLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.detail');
    Route::get('/inventoryControl/laporanpenjualanharian/tambah', [inventoryControlController::class, 'tambahLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.tambah');
    Route::post('/inventoryControl/laporanpenjualanharian/tambah/simpan', [inventoryControlController::class, 'simpanTambahLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.simpan');
    Route::get('/inventoryControl/laporanpenjualanharian/edit/{id}', [inventoryControlController::class, 'editLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.edit');
    Route::put('/inventoryControl/laporanpenjualanharian/edit/{id}/simpan', [inventoryControlController::class, 'simpanEditLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.update');
    Route::delete('/inventoryControl/laporanpenjualanharian/hapus/{id}', [inventoryControlController::class, 'hapusLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.hapus');

    Route::get('/inventoryControl/laporanstokharian', [inventoryControlController::class, 'laporanStokHarianInventoryControl'])->name('inventoryControl.laporanStokHarian');
    Route::post('/inventoryControl/laporanStokHarian/tambah', [inventoryControlController::class, 'tambahLaporanStokHarianInventoryControl'])->name('inventoryControl.laporanStokHarian.tambah');
    Route::get('/inventoryControl/laporanstokharian/detail/{id}', [inventoryControlController::class, 'detailLaporanStokHarianInventoryControl'])->name('inventoryControl.laporanStokHarian.detail');
    Route::delete('/inventoryControl/laporanstokharian/hapus/{id}', [inventoryControlController::class, 'hapusLaporanStokHarianInventoryControl'])->name('inventoryControl.laporanStokHarian.hapus');

    Route::get('/inventoryControl/pengaturan/kategoriMenu', [inventoryControlController::class, 'pengaturanKategoriMenu'])->name('inventoryControl.pengaturanKategoriMenu');
    Route::post('/inventoryControl/pengaturan/kategoriMenu/tambah', [inventoryControlController::class, 'tambahKategoriMenu'])->name('inventoryControl.pengaturanKategoriMenu.tambah');
    Route::put('/inventoryControl/pengaturan/kategoriMenu/ubah/{id}', [inventoryControlController::class, 'ubahKategoriMenu'])->name('inventoryControl.pengaturanKategoriMenu.ubah');
    Route::delete('/inventoryControl/pengaturan/kategoriMenu/hapus/{id}', [inventoryControlController::class, 'hapusKategoriMenu'])->name('inventoryControl.pengaturanKategoriMenu.hapus');

    Route::get('/inventoryControl/pengaturan/menu', [inventoryControlController::class, 'pengaturanMenu'])->name('inventoryControl.pengaturanMenu');
    Route::post('/inventoryControl/pengaturan/menu/tambah', [inventoryControlController::class, 'tambahMenu'])->name('inventoryControl.pengaturanMenu.tambah');
    Route::post('/inventoryControl/pengaturan/menu/resepMenu/tambah', [inventoryControlController::class, 'tambahResepMenu'])->name('inventoryControl.pengaturanMenu.tambahResepMenu');
    Route::delete('/inventoryControl/pengaturan/menu/hapus/{id}', [inventoryControlController::class, 'hapusMenu'])->name('inventoryControl.pengaturanMenu.hapus');

    Route::get('/inventoryControl/pengaturan/akunpengguna', [authController::class, 'registerView'])->name('inventoryControl.registerAkun');
    Route::post('/inventoryControl/pengaturan/akunpengguna/tambah', [authController::class, 'registerAkunTambah'])->name('inventoryControl.registerAkun.tambah');
});

// Store Manager Routes
Route::middleware(['auth', 'jabatan:storeManager'])->group(function () {
    Route::get('/storeManager/dashboard', [storeManagerController::class, 'dashboardManager'])->name('manager.dashboard');
    Route::get('/storeManager/inventori', [storeManagerController::class, 'inventoriManager'])->name('manager.inventori');

    Route::get('/storeManager/laporankedatanganbahanbaku', [storeManagerController::class, 'laporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku');
    Route::get('/storeManager/laporankedatanganbahanbaku/detail/{id}', [storeManagerController::class, 'detailLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.detail');
    Route::get('/storeManager/laporankedatanganbahanbaku/tambah/{id}', [storeManagerController::class, 'tambahLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.tambah');
    Route::put('/storeManager/laporankedatanganbahanbaku/tambah/{id}/simpan', [storeManagerController::class, 'simpanTambahLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.simpan');
    Route::get('/storeManager/laporankedatanganbahanbaku/edit/{id}', [storeManagerController::class, 'editLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.edit');
    Route::put('/storeManager/laporankedatanganbahanbaku/edit/{id}/simpan', [storeManagerController::class, 'simpanEditLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.update');
    Route::delete('/storeManager/laporankedatanganbahanbaku/hapus/{id}', [storeManagerController::class, 'hapusLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.hapus');

    Route::get('/storeManager/laporanpermintaanbahanbaku', [storeManagerController::class, 'laporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku');
    Route::get('/storeManager/laporanpermintaanbahanbaku/detail/{id}', [storeManagerController::class, 'detailLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.detail');
    Route::get('/storeManager/laporanpermintaanbahanbaku/tambah', [storeManagerController::class, 'tambahLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.tambah');
    Route::post('/storeManager/laporanpermintaanbahanbaku/tambah/simpan', [storeManagerController::class, 'simpanTambahLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.simpan');
    Route::get('/storeManager/laporanpermintaanbahanbaku/edit/{id}', [storeManagerController::class, 'editLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.edit');
    Route::put('/storeManager/laporanpermintaanbahanbaku/edit/{id}/simpan', [storeManagerController::class, 'simpanEditLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.update');
    Route::delete('/storeManager/laporanpermintaanbahanbaku/hapus/{id}', [storeManagerController::class, 'hapusLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.hapus');

    Route::get('/storeManager/laporanstokharian', [storeManagerController::class, 'laporanStokHarianManager'])->name('manager.laporanStokHarian');
    Route::get('/storeManager/laporanstokharian/detail/{id}', [storeManagerController::class, 'detailLaporanStokHarianManager'])->name('manager.laporanStokHarian.detail');

    Route::get('/storeManager/laporanstokharian/pengeluaranbahanbaku/tambah/{id}', [storeManagerController::class, 'tambahLaporanPengeluaranStokHarianBahanBakuManager'])->name('manager.laporanStokPengeluaranHarianBahanBaku.tambah');
    Route::post('/storeManager/laporanstokharian/pengeluaranbahanbaku/tambah/{id}/simpan', [storeManagerController::class, 'simpanTambahLaporanPengeluaranStokHarianBahanBakuManager'])->name('manager.laporanStokPengeluaranHarianBahanBaku.simpan');
    Route::get('/storeManager/laporanstokharian/pengeluaranbahanbaku/edit/{id}/{tanggal}', [storeManagerController::class, 'editLaporanPengeluaranStokHarianBahanBakuManager'])->name('manager.laporanStokPengeluaranHarianBahanBaku.edit');
    Route::put('/storeManager/laporanstokharian/pengeluaranbahanbaku/edit/{id}/{tanggal}/simpan', [storeManagerController::class, 'simpanEditLaporanPengeluaranStokHarianBahanBakuManager'])->name('manager.laporanStokPengeluaranHarianBahanBaku.update');

    Route::get('/storeManager/laporanstokharian/pengeluaranbuah/tambah/{id}', [storeManagerController::class, 'tambahLaporanPengeluaranStokHarianBuahManager'])->name('manager.laporanStokPengeluaranHarianBuah.tambah');
    Route::post('/storeManager/laporanstokharian/pengeluaranbuah/tambah/{id}/simpan', [storeManagerController::class, 'simpanTambahLaporanPengeluaranStokHarianBuahManager'])->name('manager.laporanStokPengeluaranHarianBuah.simpan');
    Route::get('/storeManager/laporanstokharian/pengeluaranbuah/edit/{id}/{tanggal}', [storeManagerController::class, 'editLaporanPengeluaranStokHarianBuahManager'])->name('manager.laporanStokPengeluaranHarianBuah.edit');
    Route::put('/storeManager/laporanstokharian/pengeluaranbuah/edit/{id}/{tanggal}/simpan', [storeManagerController::class, 'simpanEditLaporanPengeluaranStokHarianBuahManager'])->name('manager.laporanStokPengeluaranHarianBuah.update');

    Route::get('/storeManager/laporanpenjualanharian', [storeManagerController::class, 'laporanPenjualanHarianManager'])->name('manager.laporanPenjualanHarian');
    Route::get('/storeManager/laporanpenjualanharian/detail/{id}', [storeManagerController::class, 'detailLaporanPenjualanHarianManager'])->name('manager.laporanPenjualanHarian.detail');
});
