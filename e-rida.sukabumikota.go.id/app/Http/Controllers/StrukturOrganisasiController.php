<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StrukturOrganisasi;
use Illuminate\Support\Facades\Storage;

class StrukturOrganisasiController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        $data = StrukturOrganisasi::latest()->get();
        return view('admin.profile.struktur', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();

        if ($request->hasFile('gambar')) {
            $input['gambar'] = $request->file('gambar')->store('struktur-organisasi', 'public');
        }

        StrukturOrganisasi::create($input);

        return redirect()->back()->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = StrukturOrganisasi::findOrFail($id);
        $input = $request->all();

        if ($request->hasFile('gambar')) {
            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                Storage::disk('public')->delete($item->gambar);
            }
            $input['gambar'] = $request->file('gambar')->store('struktur-organisasi', 'public');
        } else {
            unset($input['gambar']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = StrukturOrganisasi::findOrFail($id);

        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }

    // --- FRONT END METHOD ---
    
    public function indexPublic()
    {
        $data = StrukturOrganisasi::where('status', 'Publish')->get();
        return view('Profil.StrukturOrganisasi', compact('data'));
    }
}