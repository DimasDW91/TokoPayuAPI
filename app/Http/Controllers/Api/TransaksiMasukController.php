<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TransaksiMasuk;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiMasukController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/transaksi-masuk
     * Filter: ?id_supplier=, ?tgl_dari=, ?tgl_sampai=
     */
    public function index(Request $request)
    {
        $query = TransaksiMasuk::with('supplier')
            ->withCount('details');

        if ($request->filled('id_supplier')) {
            $query->where('id_supplier', $request->id_supplier);
        }

        if ($request->filled('tgl_dari')) {
            $query->whereDate('tgl_masuk', '>=', $request->tgl_dari);
        }

        if ($request->filled('tgl_sampai')) {
            $query->whereDate('tgl_masuk', '<=', $request->tgl_sampai);
        }

        $transaksi = $query->orderByDesc('tgl_masuk')->get();
        return $this->success($transaksi);
    }

    /**
     * POST /api/transaksi-masuk
     * Body:
     * {
     *   "id_supplier": 1,
     *   "tgl_masuk": "2026-06-28 10:00:00",
     *   "details": [
     *     { "id_produk": 1, "jumlah": 10, "harga_beli_saat_ini": 5000 }
     *   ]
     * }
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'id_supplier'                    => 'required|exists:supplier,id_supplier',
                'tgl_masuk'                      => 'required|date',
                'details'                        => 'required|array|min:1',
                'details.*.id_produk'            => 'required|exists:produk,id_produk',
                'details.*.jumlah'               => 'required|integer|min:1',
                'details.*.harga_beli_saat_ini'  => 'required|integer|min:0',
            ]);
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal', 422, $e->errors());
        }

        DB::beginTransaction();
        try {
            // Hitung total harga
            $totalHarga = collect($validated['details'])
                ->sum(fn($d) => $d['jumlah'] * $d['harga_beli_saat_ini']);

            $transaksi = TransaksiMasuk::create([
                'id_supplier' => $validated['id_supplier'],
                'tgl_masuk'   => $validated['tgl_masuk'],
                'total_harga' => $totalHarga,
            ]);

            foreach ($validated['details'] as $detail) {
                $transaksi->details()->create($detail);

                // Update stok produk
                Produk::where('id_produk', $detail['id_produk'])
                    ->increment('stok', $detail['jumlah']);
            }

            DB::commit();

            $transaksi->load(['supplier', 'details.produk']);
            return $this->success($transaksi, 'Transaksi masuk berhasil disimpan', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('Gagal menyimpan transaksi: ' . $e->getMessage(), 500);
        }
    }

    /**
     * GET /api/transaksi-masuk/{id}
     */
    public function show($id)
    {
        $transaksi = TransaksiMasuk::with(['supplier', 'details.produk'])->find($id);

        if (!$transaksi) {
            return $this->error('Transaksi tidak ditemukan', 404);
        }

        return $this->success($transaksi);
    }

    /**
     * DELETE /api/transaksi-masuk/{id}
     * Menghapus transaksi dan mengembalikan stok
     */
    public function destroy($id)
    {
        $transaksi = TransaksiMasuk::with('details')->find($id);

        if (!$transaksi) {
            return $this->error('Transaksi tidak ditemukan', 404);
        }

        DB::beginTransaction();
        try {
            // Kembalikan stok
            foreach ($transaksi->details as $detail) {
                Produk::where('id_produk', $detail->id_produk)
                    ->decrement('stok', $detail->jumlah);
            }

            $transaksi->delete(); // cascade hapus details otomatis
            DB::commit();

            return $this->success(null, 'Transaksi masuk berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->error('Gagal menghapus transaksi: ' . $e->getMessage(), 500);
        }
    }
}
