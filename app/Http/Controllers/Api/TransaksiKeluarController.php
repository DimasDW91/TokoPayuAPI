<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TransaksiKeluar;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiKeluarController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/transaksi-keluar
     * Filter: ?jenis_keluar=Penjualan|Rusak|Expired, ?tgl_dari=, ?tgl_sampai=
     */
    public function index(Request $request)
    {
        $query = TransaksiKeluar::withCount('details');

        if ($request->filled('jenis_keluar')) {
            $query->where('jenis_keluar', $request->jenis_keluar);
        }

        if ($request->filled('tgl_dari')) {
            $query->whereDate('tgl_keluar', '>=', $request->tgl_dari);
        }

        if ($request->filled('tgl_sampai')) {
            $query->whereDate('tgl_keluar', '<=', $request->tgl_sampai);
        }

        $transaksi = $query->orderByDesc('tgl_keluar')->get();
        return $this->success($transaksi);
    }

    /**
     * POST /api/transaksi-keluar
     * Body:
     * {
     *   "tgl_keluar": "2026-06-28 10:00:00",
     *   "jenis_keluar": "Penjualan",
     *   "details": [
     *     { "id_produk": 1, "jumlah": 3, "harga_jual_saat_ini": 8000 }
     *   ]
     * }
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'tgl_keluar'                     => 'required|date',
                'jenis_keluar'                   => 'required|in:Penjualan,Rusak,Expired',
                'details'                        => 'required|array|min:1',
                'details.*.id_produk'            => 'required|exists:produk,id_produk',
                'details.*.jumlah'               => 'required|integer|min:1',
                'details.*.harga_jual_saat_ini'  => 'required|integer|min:0',
            ]);
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal', 422, $e->errors());
        }

        // Validasi ketersediaan stok sebelum memproses
        $stokErrors = [];
        foreach ($validated['details'] as $detail) {
            $produk = Produk::find($detail['id_produk']);
            if ($produk->stok < $detail['jumlah']) {
                $stokErrors[] = "Stok {$produk->nama_produk} tidak mencukupi. Tersedia: {$produk->stok}, diminta: {$detail['jumlah']}";
            }
        }

        if (!empty($stokErrors)) {
            return $this->error('Stok tidak mencukupi', 422, $stokErrors);
        }

        DB::beginTransaction();
        try {
            // Untuk jenis Rusak/Expired, total_pendapatan = 0
            $totalPendapatan = $validated['jenis_keluar'] === 'Penjualan'
                ? collect($validated['details'])->sum(fn($d) => $d['jumlah'] * $d['harga_jual_saat_ini'])
                : 0;

            $transaksi = TransaksiKeluar::create([
                'tgl_keluar'       => $validated['tgl_keluar'],
                'jenis_keluar'     => $validated['jenis_keluar'],
                'total_pendapatan' => $totalPendapatan,
            ]);

            foreach ($validated['details'] as $detail) {
                $transaksi->details()->create($detail);

                // Kurangi stok produk
                Produk::where('id_produk', $detail['id_produk'])
                    ->decrement('stok', $detail['jumlah']);
            }

            DB::commit();

            $transaksi->load(['details.produk']);
            return $this->success($transaksi, 'Transaksi keluar berhasil disimpan', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('Gagal menyimpan transaksi: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/transaksi-keluar/{id}
     */
    public function show($id)
    {
        $transaksi = TransaksiKeluar::with(['details.produk'])->find($id);

        if (!$transaksi) {
            return $this->error('Transaksi tidak ditemukan', 404);
        }

        return $this->success($transaksi);
    }

    /**
     * DELETE /api/transaksi-keluar/{id}
     * Mengembalikan stok saat transaksi dihapus
     */
    public function destroy($id)
    {
        $transaksi = TransaksiKeluar::with('details')->find($id);

        if (!$transaksi) {
            return $this->error('Transaksi tidak ditemukan', 404);
        }

        DB::beginTransaction();
        try {
            foreach ($transaksi->details as $detail) {
                Produk::where('id_produk', $detail->id_produk)
                    ->increment('stok', $detail->jumlah);
            }

            $transaksi->delete();
            DB::commit();

            return $this->success(null, 'Transaksi keluar berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('Gagal menghapus transaksi: ' . $e->getMessage(), 500);
        }
    }
}
