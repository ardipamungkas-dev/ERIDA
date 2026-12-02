<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsulanKajian;
use Illuminate\Support\Facades\Storage;

class UsulanKajianController extends Controller
{
    // --- FRONT END METHODS ---

    // 1. Menampilkan Halaman Daftar Usulan (untuk Pengunjung/Pengaju melihat status)
    public function indexPublic()
    {
        $data = UsulanKajian::latest()->paginate(10);
        return view('ForumKomunikasi.UsulanKajian', compact('data'));
    }

    // 3. Menyimpan Usulan Baru (Dari Form Frontend)
    public function storePublic(Request $request)
    {
        $request->validate([
            'judul_usulan' => 'required|string|max:255',
            'identifikasi_masalah' => 'required',
            'tujuan_kajian' => 'required',
            'instansi' => 'required',
            'email' => 'required|email',
            'phone' => 'nullable',
            'file_tor' => 'nullable|mimes:pdf|max:10240', 
        ]);

        $data = $request->all();
        $data['status'] = 'Diajukan'; 

        if ($request->hasFile('file_tor')) {
            $data['file_tor'] = $request->file('file_tor')->store('usulan_kajian', 'public');
        }

        UsulanKajian::create($data);

        return redirect()->back()->with('success', 'Usulan kajian Anda berhasil dikirim! Mohon tunggu proses verifikasi admin.');
    }

    // --- ADMIN METHODS (APPROVAL, EDIT, DELETE) ---

    // 4. Menampilkan Daftar Usulan di Admin Panel
    public function index()
    {
        $data = UsulanKajian::latest()->get();
        return view('admin.forum.usulankajian', compact('data'));
    }

    // 5. Mengubah Status Secara Cepat (Approval/Rejection dari tombol Setujui/Tolak)
    public function updateStatus(Request $request, $id)
    {
        $usulan = UsulanKajian::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:Diajukan,Disetujui,Ditolak'
        ]);

        $usulan->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status usulan diperbarui menjadi' . $request->status);
    }

    /**
     * FITUR EDIT: Mengupdate data usulan melalui Modal Admin
     */
    public function update(Request $request, $id)
    {
        $usulan = UsulanKajian::findOrFail($id);

        $request->validate([
            'judul_usulan' => 'required|string|max:255',
            'instansi'     => 'required|string|max:255',
            'status'       => 'required|in:Diajukan,Disetujui,Ditolak',
        ]);

        $usulan->update([
            'judul_usulan' => $request->judul_usulan,
            'instansi'     => $request->instansi,
            'status'       => $request->status,
        ]);

        return redirect()->back()->with('success', 'Data usulan kajian berhasil diperbarui');
    }

    /**
     * FITUR HAPUS: Menghapus data permanen beserta filenya
     */
    public function destroy($id)
    {
        $usulan = UsulanKajian::findOrFail($id);
        
        // Hapus file TOR dari storage jika ada
        if ($usulan->file_tor && Storage::disk('public')->exists($usulan->file_tor)) {
            Storage::disk('public')->delete($usulan->file_tor);
        }

        $usulan->delete();

        return redirect()->back()->with('success', 'Usulan kajian berhasil dihapus secara permanen');
    }
}