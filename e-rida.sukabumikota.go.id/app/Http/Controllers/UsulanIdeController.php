<?php

namespace App\Http\Controllers;

use App\Models\UsulanIde;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UsulanIdeController extends Controller
{
    public function indexPublic()
    {
        $data = UsulanIde::latest()->paginate(10);
        return view('ForumKomunikasi.UsulanIde', compact('data'));
    }

    // Simpan Pengajuan dari User
    public function storePublic(Request $request)
    {
        // 1. Validasi ketat
    $request->validate([
        'judul' => 'required|string|max:255',
        'identifikasi_masalah' => 'required',
        'tujuan_penelitian' => 'required', // Wajib diisi
        'instansi' => 'required',
        'nama' => 'required',
        'email' => 'required|email',
        'no_handphone' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,png,jpeg|max:10240',
        'tor' => 'nullable|mimes:pdf|max:10240',
    ]);

    // 2. Mapping data secara EXPLICIT (Jangan pakai $request->all())
    $data = [
        'judul'                => $request->judul,
        'identifikasi_masalah' => $request->identifikasi_masalah,
        'tujuan_penelitian'    => $request->tujuan_penelitian, 
        'instansi'             => $request->instansi,
        'nama'                 => $request->nama,
        'email'                => $request->email,
        'no_handphone'         => $request->no_handphone,
        'status'               => 'Diajukan',
    ];

    // 3. Simpan File Image
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('usulan_ide/images', 'public');
    }

    // 4. Simpan File TOR
    if ($request->hasFile('tor')) {
        $data['tor'] = $request->file('tor')->store('usulan_ide/docs', 'public');
    }

    // 5. Eksekusi Create
    UsulanIde::create($data);

    return redirect()->back()->with('success', 'Usulan Ide berhasil dikirim!');
    }
public function update(Request $request, $id)
{
    $item = UsulanIde::findOrFail($id);

    // 1. Validasi Data
    $request->validate([
        'judul'    => 'required|string|max:255',
        'instansi' => 'required|string|max:255',
        'status'   => 'required|in:Diajukan,Disetujui,Ditolak',
        'image'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Max 2MB
        'tor'      => 'nullable|mimes:pdf|max:10240', // Max 10MB
    ]);

    // 2. Update Data Teks
    $item->judul = $request->judul;
    $item->instansi = $request->instansi;
    $item->status = $request->status;

    // 3. Handle Update Gambar (Image)
    if ($request->hasFile('image')) {
        // Hapus gambar lama jika ada
        if ($item->image && \Storage::disk('public')->exists($item->image)) {
            \Storage::disk('public')->delete($item->image);
        }
        // Simpan gambar baru
        $item->image = $request->file('image')->store('usulan_ide/images', 'public');
    }

    // 4. Handle Update Dokumen (TOR)
    if ($request->hasFile('tor')) {
        // Hapus TOR lama jika ada
        if ($item->tor && \Storage::disk('public')->exists($item->tor)) {
            \Storage::disk('public')->delete($item->tor);
        }
        // Simpan TOR baru
        $item->tor = $request->file('tor')->store('usulan_ide/tor', 'public');
    }

    // 5. Simpan ke Database
    $item->save();

    return redirect()->back()->with('success', 'Data dan Berkas berhasil diperbarui!');
}
    // Update Status oleh Admin
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Disetujui,Ditolak']);
        $ide = UsulanIde::findOrFail($id);
        $ide->update(['status' => $request->status]);

        return back()->with('success', 'Status Usulan Ide telah diperbarui!');
    }

    public function index()
    {
        $data = UsulanIde::latest()->get();
        return view('admin.forum.usulanide', compact('data'));
    }

    public function destroy($id)
    {
        $ide = UsulanIde::findOrFail($id);

        // Hapus file Image jika ada
        if ($ide->image && Storage::disk('public')->exists($ide->image)) {
            Storage::disk('public')->delete($ide->image);
        }

        // Hapus file TOR jika ada
        if ($ide->tor && Storage::disk('public')->exists($ide->tor)) {
            Storage::disk('public')->delete($ide->tor);
        }

        // Hapus data dari database
        $ide->delete();

        return redirect()->back()->with('success', 'Usulan Ide dan berkas terkait berhasil dihapus selamanya.');
    }
}
