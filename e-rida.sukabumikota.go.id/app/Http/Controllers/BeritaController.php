<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        // Urutkan berdasarkan tanggal manual terbaru
        $data = Berita::orderBy('tanggal', 'desc')->get();
        return view('admin.informasi.berita', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'tanggal' => 'required|date', // Validasi tanggal manual
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();
        $input['slug'] = Str::slug($request->judul) . '-' . time();
        $input['penulis'] = auth()->user()->name; // Otomatis ambil nama admin yang login

        if ($request->hasFile('gambar')) {
            $input['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($input);

        return redirect()->back()->with('success', 'Berita berhasil diterbitkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'tanggal' => 'required|date', // Validasi tanggal manual
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = Berita::findOrFail($id);
        $input = $request->all();

        if ($item->judul != $request->judul) {
            $input['slug'] = Str::slug($request->judul) . '-' . time();
        }

        if ($request->hasFile('gambar')) {
            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                Storage::disk('public')->delete($item->gambar);
            }
            $input['gambar'] = $request->file('gambar')->store('berita', 'public');
        } else {
            unset($input['gambar']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Berita::findOrFail($id);
        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }
        $item->delete();
        return redirect()->back()->with('success', 'Berita berhasil dihapus!');
    }

    // --- FRONT END METHODS ---
    public function indexPublic()
    {
        $data = Berita::where('status', 'Publish')
                      ->orderBy('tanggal', 'desc') // Gunakan tanggal manual
                      ->paginate(6);
        return view('Informasi.Berita', compact('data'));
    }

    public function showPublic($slug)
    {
        $berita = Berita::where('slug', $slug)->where('status', 'Publish')->firstOrFail();
        $recentNews = Berita::where('status', 'Publish')
                            ->where('id', '!=', $berita->id)
                            ->orderBy('tanggal', 'desc') // Gunakan tanggal manual
                            ->take(5)
                            ->get();

        return view('Informasi.BeritaDetail', compact('berita', 'recentNews'));
    }
}