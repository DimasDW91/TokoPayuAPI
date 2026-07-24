<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\TransaksiMasuk;
use App\Models\TransaksiKeluar;
use App\Models\Supplier;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/dashboard
     * Ringkasan statistik toko
     */
    public function index()
    {
        $data = [
            'total_produk'      => Produk::count(),
            'total_kategori'    => Kategori::count(),
            'total_supplier'    => Supplier::count(),
            'stok_menipis'      => Produk::stokMinimum()->count(),
            'produk_stok_nol'   => Produk::where('stok', 0)->count(),

            // Transaksi bulan ini
            'transaksi_masuk_bulan_ini' => TransaksiMasuk::whereMonth('tgl_masuk', now()->month)
                ->whereYear('tgl_masuk', now()->year)
                ->count(),

            'pengeluaran_bulan_ini' => TransaksiMasuk::whereMonth('tgl_masuk', now()->month)
                ->whereYear('tgl_masuk', now()->year)
                ->sum('total_harga'),

            'transaksi_keluar_bulan_ini' => TransaksiKeluar::whereMonth('tgl_keluar', now()->month)
                ->whereYear('tgl_keluar', now()->year)
                ->where('jenis_keluar', 'Penjualan')
                ->count(),

            'pendapatan_bulan_ini' => TransaksiKeluar::whereMonth('tgl_keluar', now()->month)
                ->whereYear('tgl_keluar', now()->year)
                ->where('jenis_keluar', 'Penjualan')
                ->sum('total_pendapatan'),
        ];

        return $this->success($data);
    }

    /**
     * GET /api/dashboard/stok-menipis
     * Daftar produk dengan stok <= stok_minimum
     */
    public function stokMenipis()
    {
        $produk = Produk::with('kategori')
            ->stokMinimum()
            ->orderBy('stok')
            ->get();

        return $this->success($produk);
    }

    /**
     * GET /api/dashboard/penjualan-harian
     * Rekap penjualan per hari (30 hari terakhir)
     */
    public function penjualanHarian()
    {
        $data = TransaksiKeluar::select(
                DB::raw('DATE(tgl_keluar) as tanggal'),
                DB::raw('SUM(total_pendapatan) as total'),
                DB::raw('COUNT(*) as jumlah_transaksi')
            )
            ->where('jenis_keluar', 'Penjualan')
            ->where('tgl_keluar', '>=', now()->subDays(30))
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        return $this->success($data);
    }

    /**
     * GET /api/dashboard/produk-terlaris
     * Top 10 produk terlaris
     */
    public function produkTerlaris(Request $request)
    {
        $limit = $request->get('limit', 10);

        $data = DB::table('detail_transaksi_keluar as dtk')
            ->join('transaksi_keluar as tk', 'dtk.id_keluar', '=', 'tk.id_keluar')
            ->join('produk as p', 'dtk.id_produk', '=', 'p.id_produk')
            ->select(
                'p.id_produk',
                'p.nama_produk',
                'p.satuan',
                DB::raw('SUM(dtk.jumlah) as total_terjual'),
                DB::raw('SUM(dtk.jumlah * dtk.harga_jual_saat_ini) as total_pendapatan')
            )
            ->where('tk.jenis_keluar', 'Penjualan')
            ->groupBy('p.id_produk', 'p.nama_produk', 'p.satuan')
            ->orderByDesc('total_terjual')
            ->limit($limit)
            ->get();

        return $this->success($data);
    }
}
