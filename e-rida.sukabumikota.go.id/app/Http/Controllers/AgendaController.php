<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AgendaController extends Controller
{
    // --- ADMIN METHODS ---

    public function index()
    {
        $data = Agenda::latest()->get();
        return view('admin.informasi.agenda', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $input = $request->all();
        $input['slug'] = Str::slug($request->judul) . '-' . time();

        if ($request->hasFile('gambar')) {
            $input['gambar'] = $request->file('gambar')->store('agenda', 'public');
        }

        Agenda::create($input);

        return redirect()->back()->with('success', 'Agenda berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $item = Agenda::findOrFail($id);
        $input = $request->all();

        // Update Slug jika judul berubah
        if ($item->judul != $request->judul) {
            $input['slug'] = Str::slug($request->judul) . '-' . time();
        }

        if ($request->hasFile('gambar')) {
            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                Storage::disk('public')->delete($item->gambar);
            }
            $input['gambar'] = $request->file('gambar')->store('agenda', 'public');
        } else {
            unset($input['gambar']);
        }

        $item->update($input);

        return redirect()->back()->with('success', 'Agenda berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $item = Agenda::findOrFail($id);

        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Agenda berhasil dihapus!');
    }

    // --- FRONT END METHODS ---

    // Halaman Daftar Agenda
    public function indexPublic()
    {
        $data = Agenda::where('status', 'Publish')
                      ->orderBy('tanggal_mulai', 'desc') // Urutkan dari tanggal terbaru
                      ->paginate(6);
        return view('Informasi.Agenda', compact('data'));
    }

    // Halaman Detail Agenda (Jika diklik)
    public function showPublic($slug)
    {
        $agenda = Agenda::where('slug', $slug)->where('status', 'Publish')->firstOrFail();
        return view('Informasi.AgendaDetail', compact('agenda'));
    }
}