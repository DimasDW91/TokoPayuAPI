<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SupplierController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/supplier
     */
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $query->where('nama_supplier', 'like', '%' . $request->search . '%');
        }

        $supplier = $query->orderBy('nama_supplier')->get();
        return $this->success($supplier);
    }

    /**
     * POST /api/supplier
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_supplier' => 'required|string|max:100',
                'kontak'        => 'required|string|max:20',
                'alamat'        => 'required|string',
            ]);

            $supplier = Supplier::create($validated);
            return $this->success($supplier, 'Supplier berhasil ditambahkan', 201);
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal', 422, $e->errors());
        }
    }

    /**
     * GET /api/supplier/{id}
     */
    public function show($id)
    {
        $supplier = Supplier::with('transaksiMasuks')->find($id);

        if (!$supplier) {
            return $this->error('Supplier tidak ditemukan', 404);
        }

        return $this->success($supplier);
    }

    /**
     * PUT /api/supplier/{id}
     */
    public function update(Request $request, $id)
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return $this->error('Supplier tidak ditemukan', 404);
        }

        try {
            $validated = $request->validate([
                'nama_supplier' => 'required|string|max:100',
                'kontak'        => 'required|string|max:20',
                'alamat'        => 'required|string',
            ]);

            $supplier->update($validated);
            return $this->success($supplier, 'Supplier berhasil diperbarui');
        } catch (ValidationException $e) {
            return $this->error('Validasi gagal', 422, $e->errors());
        }
    }

    /**
     * DELETE /api/supplier/{id}
     */
    public function destroy($id)
    {
        $supplier = Supplier::find($id);

        if (!$supplier) {
            return $this->error('Supplier tidak ditemukan', 404);
        }

        $supplier->delete();
        return $this->success(null, 'Supplier berhasil dihapus');
    }
}
