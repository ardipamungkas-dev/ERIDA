<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DinasController extends Controller
{
    
    // --- SELF-PROFILE MANAGEMENT METHODS (Pengguna saat ini) ---

    /**
     * Menampilkan halaman 'Profil saya' dengan data pengguna saat ini.
     */
    public function profile()
    {
        // Mengambil data pengguna yang sedang login
        $user = Auth::user();
        
        // Cek apakah pengguna sudah login (redundant jika ada middleware 'auth', tapi lebih aman)
        if (!$user) {
            return redirect()->route('login'); 
        }

        // Tampilkan view dan kirimkan objek user
        return view('dinas.profil', compact('user'));
    }

    /**
     * Memperbarui data diri pengguna (Email, No Hp, Nama Lengkap).
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Input Data Diri
        $request->validate([
            // Menggunakan 'name' untuk nama lengkap (sesuai kolom database)
            'name' => ['required', 'string', 'max:255'], 
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
           // Tambahkan validasi no_hp
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh pengguna lain.',
            'name.required' => 'Nama Lengkap wajib diisi.',
            // Tambahkan pesan khusus jika Anda mau
        ]);

        // 2. Simpan Perubahan Data Diri
        $user->email = $request->email;
        $user->name = $request->name;    
          
        // Mengambil dari input name="name"
        // Mengambil dari input name="no_hp"
        
        $user->save();

        // Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Data Diri berhasil diperbarui!');
    }

    /**
     * Memperbarui password pengguna.
     */
    public function updatePassword(Request $request)
    {
        // Panggil validasi password
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'], 
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi Password tidak cocok.',
        ]);

        $user = Auth::user();

        // Simpan Password Baru yang sudah di-hash
        $user->password = Hash::make($request->password);
        $user->save();

        // Redirect kembali dengan pesan sukses
        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }
}