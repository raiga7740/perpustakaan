<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    // Ambil data dari session
    private function getBuku()
    {
        $buku = session('buku_list', []);
        
        // Jika session kosong, isi dengan data awal
        if (empty($buku)) {
            $buku = [
                ['id' => 1, 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005],
                ['id' => 2, 'judul' => 'Bumi', 'penulis' => 'Tere Liye', 'tahun' => 2014],
                ['id' => 3, 'judul' => 'Filosofi Kopi', 'penulis' => 'Dewi Lestari', 'tahun' => 2006],
            ];
            session(['buku_list' => $buku]);
        }
        
        return $buku;
    }
    
    // Halaman daftar buku
    public function index()
    {
        $buku = $this->getBuku();
        return view('buku.index', compact('buku'));
    }
    
    // Halaman form tambah buku
    public function create()
    {
        return view('buku.create');
    }
    
    // Proses simpan buku baru
    public function store(Request $request)
    {
        // Ambil data yang sudah ada
        $buku = $this->getBuku();
        
        // Buat ID baru
        $newId = count($buku) + 1;
        
        // Data buku baru
        $bukuBaru = [
            'id' => $newId,
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun' => $request->tahun,
        ];
        
        // Tambahkan ke array
        array_push($buku, $bukuBaru);
        
        // Simpan kembali ke session
        session(['buku_list' => $buku]);
        
        // Redirect ke halaman utama
        return redirect('/');
    }
}