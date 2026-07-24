<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\TransaksiMasukController;
use App\Http\Controllers\Api\TransaksiKeluarController;
use App\Http\Controllers\Api\DashboardController;

/*
|--------------------------------------------------------------------------
| Tokopayu API Routes
|--------------------------------------------------------------------------
|
| Semua route ini berada di prefix /api secara otomatis oleh Laravel.
| Tambahkan middleware 'auth:sanctum' jika ingin menggunakan autentikasi.
|
*/

// ── Dashboard & Laporan ───────────────────────────────────────────────────────
Route::prefix('dashboard')->group(function () {
    Route::get('/',                 [DashboardController::class, 'index']);
    Route::get('/stok-menipis',     [DashboardController::class, 'stokMenipis']);
    Route::get('/penjualan-harian', [DashboardController::class, 'penjualanHarian']);
    Route::get('/produk-terlaris',  [DashboardController::class, 'produkTerlaris']);
});

// ── Kategori ──────────────────────────────────────────────────────────────────
Route::apiResource('kategori', KategoriController::class)->parameters([
    'kategori' => 'id',
]);

// ── Supplier ──────────────────────────────────────────────────────────────────
Route::apiResource('supplier', SupplierController::class)->parameters([
    'supplier' => 'id',
]);

// ── Produk ────────────────────────────────────────────────────────────────────
Route::get('produk/barcode/{barcode}', [ProdukController::class, 'findByBarcode']);
Route::apiResource('produk', ProdukController::class)->parameters([
    'produk' => 'id',
]);

// ── Transaksi Masuk (Pembelian dari Supplier) ─────────────────────────────────
Route::apiResource('transaksi-masuk', TransaksiMasukController::class)
    ->parameters(['transaksi-masuk' => 'id'])
    ->except(['update']); // transaksi tidak bisa diedit, hanya hapus & buat baru

// ── Transaksi Keluar (Penjualan / Rusak / Expired) ───────────────────────────
Route::apiResource('transaksi-keluar', TransaksiKeluarController::class)
    ->parameters(['transaksi-keluar' => 'id'])
    ->except(['update']);
