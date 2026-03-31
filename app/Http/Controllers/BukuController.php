<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Peminjaman; 
use App\Models\User;
use App\Models\KoleksiPribadi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index() {
        $buku = Buku::with('kategori')->get();
        $kategori = KategoriBuku::all(); 
        return view('buku.index', compact('buku', 'kategori'));
    }

    public function store(Request $request) {
        $request->validate([
            'Judul' => 'required',
            'Penulis' => 'required',
            'Penerbit' => 'required',
            'TahunTerbit' => 'required|numeric',
            'KategoriID' => 'required',
            'Cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('Cover')) {
            $namaFile = time() . '_' . $request->file('Cover')->getClientOriginalName();
            $path = $request->file('Cover')->storeAs('covers', $namaFile, 'public');
            $data['Cover'] = $path;
        }

        Buku::create($data);
        return back()->with('success', 'Buku baru berhasil ditambahkan!');
    }

    // --- TAMBAHAN METHOD EDIT (AGAR TIDAK ERROR LAGI) ---
    public function edit($id) {
        $buku = Buku::findOrFail($id);
        $kategori = KategoriBuku::all();
        return view('buku.edit', compact('buku', 'kategori'));
    }

    // --- TAMBAHAN METHOD UPDATE ---
    public function update(Request $request, $id) {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'Judul' => 'required',
            'Penulis' => 'required',
            'Penerbit' => 'required',
            'TahunTerbit' => 'required|numeric',
            'KategoriID' => 'required',
            'Cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('Cover')) {
            // Hapus cover lama jika ada cover baru yang diupload
            if ($buku->Cover) {
                Storage::disk('public')->delete($buku->Cover);
            }
            $namaFile = time() . '_' . $request->file('Cover')->getClientOriginalName();
            $path = $request->file('Cover')->storeAs('covers', $namaFile, 'public');
            $data['Cover'] = $path;
        }

        $buku->update($data);
        return redirect('/buku')->with('success', 'Data buku berhasil diupdate!');
    }

    public function dashboard() {
        $totalBuku = Buku::count();
        $totalPinjam = Peminjaman::where('StatusPeminjaman', 'Dipinjam')->count();
        $totalUser = User::where('role', 'peminjam')->count();

        return view('dashboard', compact('totalBuku', 'totalPinjam', 'totalUser'));
    }

    public function destroy($id) {
        $buku = Buku::findOrFail($id);
        if ($buku->Cover) {
            Storage::disk('public')->delete($buku->Cover);
        }
        $buku->delete();
        return back()->with('success', 'Buku berhasil dihapus!');
    }

    // --- FITUR LAPORAN ---
    public function laporan() {
        $peminjaman = Peminjaman::with(['buku', 'user'])->get();
        return view('buku.laporan', compact('peminjaman'));
    }

    // --- FITUR PEMINJAMAN ---
    public function indexPeminjaman() { 
        $buku = Buku::with('kategori')->get(); 
        $peminjaman = Peminjaman::where('UserID', auth()->user()->UserID)
                    ->with('buku')
                    ->get(); 

        return view('peminjaman.index', compact('buku', 'peminjaman'));
    }

    public function koleksiSaya() {
        $koleksi = KoleksiPribadi::where('UserID', auth()->user()->UserID)
                    ->whereHas('buku') 
                    ->with('buku')
                    ->get();

        return view('peminjaman.koleksi', compact('koleksi'));
    }

    public function tambahKoleksi($id) {
        $exists = KoleksiPribadi::where('UserID', auth()->user()->UserID)
                                ->where('BukuID', $id)
                                ->exists();

        if(!$exists) {
            KoleksiPribadi::create([
                'UserID' => auth()->user()->UserID,
                'BukuID' => $id
            ]);
            return redirect()->back()->with('success', 'Buku berhasil ditambah ke koleksi!');
        }

        return redirect()->back()->with('info', 'Buku sudah ada di koleksi kamu.');
    }

    public function pinjam($id) {
        $buku = Buku::findOrFail($id);
        return view('peminjaman.pinjam', compact('buku'));
    }

    public function prosesPinjam(Request $request) {
        $request->validate([
            'BukuID' => 'required',
            'TanggalPeminjaman' => 'required|date',
            'TanggalPengembalian' => 'required|date|after_or_equal:TanggalPeminjaman',
        ]);

        Peminjaman::create([
            'UserID' => auth()->user()->UserID,
            'BukuID' => $request->BukuID,
            'TanggalPeminjaman' => $request->TanggalPeminjaman,
            'TanggalPengembalian' => $request->TanggalPengembalian,
            'StatusPeminjaman' => 'Dipinjam'
        ]);

        return redirect('/peminjaman')->with('success', 'Buku berhasil dipinjam, jangan lupa dibalikin ya Bub!');
    }
}