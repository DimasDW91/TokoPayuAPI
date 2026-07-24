<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $jumlahBuku       = Buku::count();
            $jumlahAnggota    = Anggota::count();
            $jumlahPeminjaman = Peminjaman::count();

            return view('perpustakaan/beranda', compact(
                'jumlahBuku',
                'jumlahAnggota',
                'jumlahPeminjaman'
            ));
        }

        // Role: anggota — tampilkan history peminjaman berdasarkan email yang sama
        // Anggota dicocokkan via email (users.email == anggota.email)
        $anggota = Anggota::where('email', $user->email)->first();

        $historyPeminjaman = [];
        if ($anggota) {
            $historyPeminjaman = Peminjaman::with('eksemplar.buku')
                ->where('id_anggota', $anggota->id_anggota)
                ->latest('tanggal_pinjam')
                ->get();
        }

        return view('perpustakaan/beranda_anggota', compact('historyPeminjaman', 'anggota'));
    }
}
