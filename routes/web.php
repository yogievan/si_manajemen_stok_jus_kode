<?php

use App\Http\Controllers\inventoryControlController;
use App\Http\Controllers\storeManagerController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    return view('auth.login');
});

// Inventory Control Routes
Route::get('/inventoryControl/dashboard', [App\Http\Controllers\inventoryControlController::class, 'dashboardInventoryControl'])->name('inventoryControl.dashboard');

Route::get('/inventoryControl/inventori', [App\Http\Controllers\inventoryControlController::class, 'inventoriInventoryControl'])->name('inventoryControl.inventori');
Route::post('/inventoryControl/inventori/tambah', [App\Http\Controllers\inventoryControlController::class, 'tambahInventoriInventoryControl'])->name('inventoryControl.inventori.tambah');
Route::delete('/inventoryControl/inventori/hapus-{id}', [App\Http\Controllers\inventoryControlController::class, 'hapusInventoriInventoryControl'])->name('inventoryControl.inventori.hapus');
Route::post('/inventoryControl/inventori/edit', [App\Http\Controllers\inventoryControlController::class, 'editInventoriInventoryControl'])->name('inventoryControl.inventori.edit');

Route::get('/inventoryControl/laporanpermintaanbahanbaku', [App\Http\Controllers\inventoryControlController::class, 'laporanPermintaanBahanBakuInventoryControl'])->name('inventoryControl.laporanPermintaanBahanBaku');
Route::get('/inventoryControl/laporanpermintaanbahanbaku/detail/{id}', [App\Http\Controllers\inventoryControlController::class, 'detailLaporanPermintaanBahanBakuInventoryControl'])->name('inventoryControl.laporanPermintaanBahanBaku.detail');
Route::get('/inventoryControl/laporanpermintaanbahanbaku/validasi/{id}', [App\Http\Controllers\inventoryControlController::class, 'validasiLaporanPermintaanBahanBakuInventoryControl'])->name('inventoryControl.laporanPermintaanBahanBaku.validasi');
Route::put('/inventoryControl/laporanpermintaanbahanbaku/validasi/{id}/simpan', [App\Http\Controllers\inventoryControlController::class, 'simpanValidasiLaporanPermintaanBahanBakuInventoryControl'])->name('inventoryControl.laporanPermintaanBahanBaku.validasi.simpan');

Route::get('/inventoryControl/laporankedatanganbahanbaku', [App\Http\Controllers\inventoryControlController::class, 'laporanKedatanganBahanBakuInventoryControl'])->name('inventoryControl.laporanKedatanganBahanBaku');
Route::get('/inventoryControl/laporankedatanganbahanbaku/detail/{id}', [App\Http\Controllers\inventoryControlController::class, 'detailLaporanKedatanganBahanBakuInventoryControl'])->name('inventoryControl.laporanKedatanganBahanBaku.detail');
Route::get('/inventoryControl/laporankedatanganbahanbaku/validasi/{id}', [App\Http\Controllers\inventoryControlController::class, 'validasiLaporanKedatanganBahanBakuInventoryControl'])->name('inventoryControl.laporanKedatanganBahanBaku.validasi');
Route::put('/inventoryControl/laporankedatanganbahanbaku/validasi/{id}/simpan', [App\Http\Controllers\inventoryControlController::class, 'simpanValidasiLaporanKedatanganBahanBakuInventoryControl'])->name('inventoryControl.laporanKedatanganBahanBaku.validasi.simpan');

Route::get('/inventoryControl/laporanpenjualanharian', [App\Http\Controllers\inventoryControlController::class, 'laporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian');
Route::get('/inventoryControl/laporanpenjualanharian/detail/{id}', [App\Http\Controllers\inventoryControlController::class, 'detailLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.detail');
Route::get('/inventoryControl/laporanpenjualanharian/tambah', [App\Http\Controllers\inventoryControlController::class, 'tambahLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.tambah');
Route::post('/inventoryControl/laporanpenjualanharian/tambah/simpan', [App\Http\Controllers\inventoryControlController::class, 'simpanTambahLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.simpan');
Route::get('/inventoryControl/laporanpenjualanharian/edit/{id}', [App\Http\Controllers\inventoryControlController::class, 'editLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.edit');
Route::put('/inventoryControl/laporanpenjualanharian/edit/{id}/simpan', [App\Http\Controllers\inventoryControlController::class, 'simpanEditLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.update');
Route::delete('/inventoryControl/laporanpenjualanharian/hapus/{id}', [App\Http\Controllers\inventoryControlController::class, 'hapusLaporanPenjualanHarianInventoryControl'])->name('inventoryControl.laporanPenjualanHarian.hapus');

Route::get('/inventoryControl/laporanstokharian', [App\Http\Controllers\inventoryControlController::class, 'laporanStokHarianInventoryControl'])->name('inventoryControl.laporanStokHarian');
Route::post('/inventoryControl/laporanStokHarian/tambah', [App\Http\Controllers\inventoryControlController::class, 'tambahLaporanStokHarianInventoryControl'])->name('inventoryControl.laporanStokHarian.tambah');
Route::get('/inventoryControl/laporanstokharian/detail/{id}', [App\Http\Controllers\inventoryControlController::class, 'detailLaporanStokHarianInventoryControl'])->name('inventoryControl.laporanStokHarian.detail');
Route::delete('/inventoryControl/laporanstokharian/hapus/{id}', [App\Http\Controllers\inventoryControlController::class, 'hapusLaporanStokHarianInventoryControl'])->name('inventoryControl.laporanStokHarian.hapus');

Route::get('/inventoryControl/laporanstokopname', [App\Http\Controllers\inventoryControlController::class, 'laporanStokOpnameInventorycontrol'])->name('inventoryControl.laporanStokOpname');
Route::post('/inventoryControl/laporanstokopname/tambah', [App\Http\Controllers\inventoryControlController::class, 'tambahLaporanStokOpnameInventorycontrol'])->name('inventoryControl.laporanStokOpname.tambah');
Route::get('/inventoryControl/laporanstokopname/detail/{id}', [App\Http\Controllers\inventoryControlController::class, 'detailLaporanStokOpnameInventorycontrol'])->name('inventoryControl.laporanStokOpname.detail');
Route::get('/inventoryControl/laporanstokopname/edit/{id}', [App\Http\Controllers\inventoryControlController::class, 'editLaporanStokOpnameInventorycontrol'])->name('inventoryControl.laporanStokOpname.edit');
Route::put('/inventoryControl/laporanstokopname/edit/{id}/simpan', [App\Http\Controllers\inventoryControlController::class, 'simpanEditLaporanStokOpnameInventorycontrol'])->name('inventoryControl.laporanStokOpname.update');
Route::delete('/inventoryControl/laporanstokopname/hapus/{id}', [App\Http\Controllers\inventoryControlController::class, 'hapusLaporanStokOpnameInventorycontrol'])->name('inventoryControl.laporanStokOpname.hapus');

Route::get('/inventoryControl/pengaturan/kategoriMenu', [App\Http\Controllers\inventoryControlController::class, 'pengaturanKategoriMenu'])->name('inventoryControl.pengaturanKategoriMenu');
Route::post('/inventoryControl/pengaturan/kategoriMenu/tambah', [App\Http\Controllers\inventoryControlController::class, 'tambahKategoriMenu'])->name('inventoryControl.pengaturanKategoriMenu.tambah');
Route::put('/inventoryControl/pengaturan/kategoriMenu/ubah/{id}', [App\Http\Controllers\inventoryControlController::class, 'ubahKategoriMenu'])->name('inventoryControl.pengaturanKategoriMenu.ubah');
Route::delete('/inventoryControl/pengaturan/kategoriMenu/hapus/{id}', [App\Http\Controllers\inventoryControlController::class, 'hapusKategoriMenu'])->name('inventoryControl.pengaturanKategoriMenu.hapus');

Route::get('/inventoryControl/pengaturan/menu', [App\Http\Controllers\inventoryControlController::class, 'pengaturanMenu'])->name('inventoryControl.pengaturanMenu');
Route::post('/inventoryControl/pengaturan/menu/tambah', [App\Http\Controllers\inventoryControlController::class, 'tambahMenu'])->name('inventoryControl.pengaturanMenu.tambah');
Route::post('/inventoryControl/pengaturan/menu/resepMenu/tambah', [App\Http\Controllers\inventoryControlController::class, 'tambahResepMenu'])->name('inventoryControl.pengaturanMenu.tambahResepMenu');
Route::delete('/inventoryControl/pengaturan/menu/hapus/{id}', [App\Http\Controllers\inventoryControlController::class, 'hapusMenu'])->name('inventoryControl.pengaturanMenu.hapus');



// Store Manager Routes
Route::get('/storeManager/dashboard', [App\Http\Controllers\storeManagerController::class, 'dashboardManager'])->name('manager.dashboard');
Route::get('/storeManager/inventori', [App\Http\Controllers\storeManagerController::class, 'inventoriManager'])->name('manager.inventori');

Route::get('/storeManager/laporankedatanganbahanbaku', [App\Http\Controllers\storeManagerController::class, 'laporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku');
Route::get('/storeManager/laporankedatanganbahanbaku/detail/{id}', [App\Http\Controllers\storeManagerController::class, 'detailLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.detail');
Route::get('/storeManager/laporankedatanganbahanbaku/tambah/{id}', [App\Http\Controllers\storeManagerController::class, 'tambahLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.tambah');
Route::put('/storeManager/laporankedatanganbahanbaku/tambah/{id}/simpan', [App\Http\Controllers\storeManagerController::class, 'simpanTambahLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.simpan');
Route::get('/storeManager/laporankedatanganbahanbaku/edit/{id}', [App\Http\Controllers\storeManagerController::class, 'editLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.edit');
Route::put('/storeManager/laporankedatanganbahanbaku/edit/{id}/simpan', [App\Http\Controllers\storeManagerController::class, 'simpanEditLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.update');
Route::delete('/storeManager/laporankedatanganbahanbaku/hapus/{id}', [App\Http\Controllers\storeManagerController::class, 'hapusLaporanKedatanganBahanBakuManager'])->name('manager.laporanKedatanganBahanBaku.hapus');

Route::get('/storeManager/laporanpermintaanbahanbaku', [App\Http\Controllers\storeManagerController::class, 'laporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku');
Route::get('/storeManager/laporanpermintaanbahanbaku/detail/{id}', [App\Http\Controllers\storeManagerController::class, 'detailLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.detail');
Route::get('/storeManager/laporanpermintaanbahanbaku/tambah', [App\Http\Controllers\storeManagerController::class, 'tambahLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.tambah');
Route::post('/storeManager/laporanpermintaanbahanbaku/tambah/simpan', [App\Http\Controllers\storeManagerController::class, 'simpanTambahLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.simpan');
Route::get('/storeManager/laporanpermintaanbahanbaku/edit/{id}', [App\Http\Controllers\storeManagerController::class, 'editLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.edit');
Route::put('/storeManager/laporanpermintaanbahanbaku/edit/{id}/simpan', [App\Http\Controllers\storeManagerController::class, 'simpanEditLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.update');
Route::delete('/storeManager/laporanpermintaanbahanbaku/hapus/{id}', [App\Http\Controllers\storeManagerController::class, 'hapusLaporanPermintaanBahanBakuManager'])->name('manager.laporanPermintaanBahanBaku.hapus');

Route::get('/storeManager/laporanstokharian', [App\Http\Controllers\storeManagerController::class, 'laporanStokHarianManager'])->name('manager.laporanStokHarian');
Route::get('/storeManager/laporanstokharian/detail/{id}', [App\Http\Controllers\storeManagerController::class, 'detailLaporanStokHarianManager'])->name('manager.laporanStokHarian.detail');

Route::get('/storeManager/laporanstokharian/pengeluaranbahanbaku/tambah/{id}', [App\Http\Controllers\storeManagerController::class, 'tambahLaporanPengeluaranStokHarianBahanBakuManager'])->name('manager.laporanStokPengeluaranHarianBahanBaku.tambah');
Route::post('/storeManager/laporanstokharian/pengeluaranbahanbaku/tambah/{id}/simpan', [App\Http\Controllers\storeManagerController::class, 'simpanTambahLaporanPengeluaranStokHarianBahanBakuManager'])->name('manager.laporanStokPengeluaranHarianBahanBaku.simpan');
Route::get('/storeManager/laporanstokharian/pengeluaranbahanbaku/edit/{id}/{tanggal}', [App\Http\Controllers\storeManagerController::class, 'editLaporanPengeluaranStokHarianBahanBakuManager'])->name('manager.laporanStokPengeluaranHarianBahanBaku.edit');
Route::put('/storeManager/laporanstokharian/pengeluaranbahanbaku/edit/{id}/{tanggal}/simpan', [App\Http\Controllers\storeManagerController::class, 'simpanEditLaporanPengeluaranStokHarianBahanBakuManager'])->name('manager.laporanStokPengeluaranHarianBahanBaku.update');

Route::get('/storeManager/laporanstokharian/pengeluaranbuah/tambah/{id}', [App\Http\Controllers\storeManagerController::class, 'tambahLaporanPengeluaranStokHarianBuahManager'])->name('manager.laporanStokPengeluaranHarianBuah.tambah');
Route::post('/storeManager/laporanstokharian/pengeluaranbuah/tambah/{id}/simpan', [App\Http\Controllers\storeManagerController::class, 'simpanTambahLaporanPengeluaranStokHarianBuahManager'])->name('manager.laporanStokPengeluaranHarianBuah.simpan');
Route::get('/storeManager/laporanstokharian/pengeluaranbuah/edit/{id}/{tanggal}', [App\Http\Controllers\storeManagerController::class, 'editLaporanPengeluaranStokHarianBuahManager'])->name('manager.laporanStokPengeluaranHarianBuah.edit');
Route::put('/storeManager/laporanstokharian/pengeluaranbuah/edit/{id}/{tanggal}/simpan', [App\Http\Controllers\storeManagerController::class, 'simpanEditLaporanPengeluaranStokHarianBuahManager'])->name('manager.laporanStokPengeluaranHarianBuah.update');

Route::get('/storeManager/laporanpenjualanharian', [App\Http\Controllers\storeManagerController::class, 'laporanPenjualanHarianManager'])->name('manager.laporanPenjualanHarian');
Route::get('/storeManager/laporanpenjualanharian/detail/{id}', [App\Http\Controllers\storeManagerController::class, 'detailLaporanPenjualanHarianManager'])->name('manager.laporanPenjualanHarian.detail');
Route::get('/storeManager/laporanstokopname', [App\Http\Controllers\storeManagerController::class, 'laporanStokOpnameManager'])->name('manager.laporanStokOpname');
