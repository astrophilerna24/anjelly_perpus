<?php
namespace App\Http\Controllers;
use App\Models\UlasanBuku;
use Illuminate\Http\Request;

class UlasanController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'BukuID' => 'required',
            'Ulasan' => 'required',
            'Rating' => 'required|integer|min:1|max:5',
        ]);

        UlasanBuku::create([
            'UserID' => auth()->user()->UserID,
            'BukuID' => $request->BukuID,
            'Ulasan' => $request->Ulasan,
            'Rating' => $request->Rating,
        ]);

        return back()->with('success', 'Terima kasih atas ulasannya!');
    }
}