<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video; // Menggunakan Model Video
use Illuminate\Support\Facades\Storage;
use URL;

class GaleriVideoController extends Controller
{
    private function getYoutubeId($url) {
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i';
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1]; // Mengembalikan ID YouTube (11 karakter)
        }
        return null;
    }

    // [Backend: Daftar Video] -> admin.galeri.video
    public function index()
    {
        $data = Video::latest()->get();
        // Menggunakan view: resources/views/admin/galeri/video.blade.php
        return view('admin.galeri.video', compact('data')); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'link_video' => 'required|url',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Publish,Draft',
        ]);

        $youtubeId = $this->getYoutubeId($request->link_video);

        if (!$youtubeId) {
            return redirect()->back()->withErrors(['link_video' => 'Link video harus berupa URL YouTube yang valid.']);
        }

        Video::create([
            'judul' => $request->judul,
            'link_video' => $youtubeId, // Simpan hanya ID
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Video berhasil diunggah!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'link_video' => 'required|url',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Publish,Draft',
        ]);

        $youtubeId = $this->getYoutubeId($request->link_video);

        if (!$youtubeId) {
            return redirect()->back()->withErrors(['link_video' => 'Link video harus berupa URL YouTube yang valid.']);
        }

        $item = Video::findOrFail($id);
        
        $item->update([
            'judul' => $request->judul,
            'link_video' => $youtubeId,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Video berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Video::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Video berhasil dihapus!');
    }

    public function indexPublic()
    {
        $data = Video::where('status', 'Publish')
                    ->latest()
                    ->paginate(12);

        // Asumsi view frontend adalah 'Galeri.Gambar'
        return view('Galeri.Video', compact('data')); 
    }
}