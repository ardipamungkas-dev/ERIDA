<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Definisi;

class DefinisiController extends Controller
{
    // --- ADMIN METHODS ---

    // 1. Menampilkan Halaman Admin (List Table)
    public function index()
    {
        $definisis = Definisi::latest()->get();
        return view('admin.profile.definisi', compact('definisis'));
    }

    // 2. Menyimpan Data Baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'status' => 'required|in:Publish,Draft',
        ]);

        Definisi::create($request->all());

        return redirect()->back()->with('success', 'Definisi berhasil ditambahkan!');
    }

    // 3. Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'status' => 'required|in:Publish,Draft',
        ]);

        $definisi = Definisi::findOrFail($id);
        $definisi->update($request->all());

        return redirect()->back()->with('success', 'Definisi berhasil diperbarui!');
    }

    // 4. Hapus Data
    public function destroy($id)
    {
        $definisi = Definisi::findOrFail($id);
        $definisi->delete();

        return redirect()->back()->with('success', 'Definisi berhasil dihapus!');
    }

    // --- FRONT END METHOD ---
    
    // 5. Menampilkan Halaman Depan (Public)
    public function indexPublic()
    {
       $definisis = Definisi::where('status', 'Publish')
                        ->orderBy('id', 'DESC')
                        ->get();

        return view('Profil.Definisi', compact('definisis'));
    }
}