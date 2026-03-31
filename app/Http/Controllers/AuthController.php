<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() { 
        return view('auth.login'); 
    }

    public function showRegister() { 
        return view('auth.register'); 
    }

    public function login(Request $request) {
        $request->validate([
            'Username' => 'required',
            'Password' => 'required'
        ]);

        if (Auth::attempt(['Username' => $request->Username, 'password' => $request->Password])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->with('error', 'Username atau Password salah, bubb!');
    }

    public function register(Request $request) {
        $request->validate([
            'Username' => 'required|unique:user',
            'Email' => 'required|email|unique:user',
            'Password' => 'required|min:5',
            'NamaLengkap' => 'required'
        ]);

        User::create([
            'Username' => $request->Username,
            'Email' => $request->Email,
            'Password' => Hash::make($request->Password),
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat' => $request->Alamat,
            'role' => 'peminjam'
        ]);

        return redirect('/login')->with('success', 'Berhasil Daftar! Silakan Login.');
    }

    // --- KELOLA PETUGAS ---

    public function indexPetugas() {
        $petugas = User::where('role', 'petugas')->get();
        return view('auth.tambah_petugas', compact('petugas'));
    }

    public function storePetugas(Request $request) {
        $request->validate([
            'Username' => 'required|unique:user',
            'Email' => 'required|email|unique:user',
            'Password' => 'required|min:5',
            'NamaLengkap' => 'required'
        ]);

        User::create([
            'Username' => $request->Username,
            'Email' => $request->Email,
            'Password' => Hash::make($request->Password),
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat' => $request->Alamat ?? '-',
            'role' => 'petugas'
        ]);

        return back()->with('success', 'Akun Petugas berhasil dibuat!');
    }

    public function editPetugas($id) {
        $petugas = User::findOrFail($id);
        return view('auth.edit_petugas', compact('petugas'));
    }

    public function updatePetugas(Request $request, $id) {
        $user = User::findOrFail($id);
        
        $request->validate([
            'Username' => 'required|unique:user,Username,'.$id.',UserID',
            'Email' => 'required|email|unique:user,Email,'.$id.',UserID',
            'NamaLengkap' => 'required'
        ]);

        $user->Username = $request->Username;
        $user->Email = $request->Email;
        $user->NamaLengkap = $request->NamaLengkap;
        $user->Alamat = $request->Alamat;

        if ($request->Password) {
            $user->Password = Hash::make($request->Password);
        }

        $user->save();
        return redirect('/admin/petugas')->with('success', 'Data petugas berhasil diperbarui!');
    }

    public function destroyPetugas($id) {
        User::findOrFail($id)->delete();
        return back()->with('success', 'Akun petugas berhasil dihapus!');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}