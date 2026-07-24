<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KategoriController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/kategori
     * Daftar semua kategori
     */
    public function index()
    {
        $kategori = Kategori::withCount('produks')->orderBy('nama_kategori')->get();
        return $this->success($kategori);
    }

    /**
     * POST /api/kategori
     * Tambah kategori baru
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_kategori' => 'required|string|max:50|unique:kategori,nama_kategori',
            ]);

            $kategori = Kategori::create($validated);
            return $this->success($kategori, 'Kategori berhasil ditambahkan', 201);
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal', 422, $e->errors());
        }
    }

    /**
     * GET /api/kategori/{id}
     * Detail kategori beserta produk di dalamnya
     */
    public function show($id)
    {
        $kategori = Kategori::with('produks')->find($id);

        if (!$kategori) {
            return $this->error('Kategori tidak ditemukan', 404);
        }

        return $this->success($kategori);
    }

    /**
     * PUT /api/kategori/{id}
     * Update kategori
     */
    public function update(Request $request, $id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return $this->error('Kategori tidak ditemukan', 404);
        }

        try {
            $validated = $request->validate([
                'nama_kategori' => 'required|string|max:50|unique:kategori,nama_kategori,' . $id . ',id_kategori',
            ]);

            $kategori->update($validated);
            return $this->success($kategori, 'Kategori berhasil diperbarui');
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal', 422, $e->errors());
        }
    }

    /**
     * DELETE /api/kategori/{id}
     * Hapus kategori
     */
    public function destroy($id)
    {
        $kategori = Kategori::find($id);

        if (!$kategori) {
            return $this->error('Kategori tidak ditemukan', 404);
        }

        $kategori->delete();
        return $this->success(null, 'Kategori berhasil dihapus');
    }
}
