<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProdukController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/produk
     * Mendukung filter: ?search=, ?id_kategori=, ?stok_minimum=1
     */
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('barcode', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('id_kategori')) {
            $query->where('id_kategori', $request->id_kategori);
        }

        if ($request->boolean('stok_minimum')) {
            $query->stokMinimum();
        }

        $produk = $query->orderBy('nama_produk')->get();
        return $this->success($produk);
    }

    /**
     * POST /api/produk
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'id_kategori'  => 'required|exists:kategori,id_kategori',
                'nama_produk'  => 'required|string|max:100',
                'barcode'      => 'nullable|string|max:50|unique:produk,barcode',
                'harga_beli'   => 'required|integer|min:0',
                'harga_jual'   => 'required|integer|min:0',
                'stok'         => 'sometimes|integer|min:0',
                'stok_minimum' => 'sometimes|integer|min:0',
                'satuan'       => 'required|string|max:20',
            ]);

            $produk = Produk::create($validated);
            $produk->load('kategori');
            return $this->success($produk, 'Produk berhasil ditambahkan', 201);
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal', 422, $e->errors());
        }
    }

    /**
     * GET /api/produk/{id}
     */
    public function show($id)
    {
        $produk = Produk::with('kategori')->find($id);

        if (!$produk) {
            return $this->error('Produk tidak ditemukan', 404);
        }

        return $this->success($produk);
    }

    /**
     * GET /api/produk/barcode/{barcode}
     */
    public function findByBarcode($barcode)
    {
        $produk = Produk::with('kategori')->where('barcode', $barcode)->first();

        if (!$produk) {
            return $this->error('Produk tidak ditemukan', 404);
        }

        return $this->success($produk);
    }

    /**
     * PUT /api/produk/{id}
     */
    public function update(Request $request, $id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return $this->error('Produk tidak ditemukan', 404);
        }

        try {
            $validated = $request->validate([
                'id_kategori'  => 'required|exists:kategori,id_kategori',
                'nama_produk'  => 'required|string|max:100',
                'barcode'      => 'nullable|string|max:50|unique:produk,barcode,' . $id . ',id_produk',
                'harga_beli'   => 'required|integer|min:0',
                'harga_jual'   => 'required|integer|min:0',
                'stok'         => 'sometimes|integer|min:0',
                'stok_minimum' => 'sometimes|integer|min:0',
                'satuan'       => 'required|string|max:20',
            ]);

            $produk->update($validated);
            $produk->load('kategori');
            return $this->success($produk, 'Produk berhasil diperbarui');
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal', 422, $e->errors());
        }
    }

    /**
     * DELETE /api/produk/{id}
     */
    public function destroy($id)
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return $this->error('Produk tidak ditemukan', 404);
        }

        $produk->delete();
        return $this->success(null, 'Produk berhasil dihapus');
    }
}
