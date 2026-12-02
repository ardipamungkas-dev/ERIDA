<?php

namespace App\Http\Controllers\Admin;
use App\Models\HasilPenelitian;
use App\Models\Slider;
use App\Models\Inovasi;
use App\Models\UsulanKajian;
use App\Models\Berita;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
{   
    $sliders = Slider::where('status', 'Publish')->latest()->get();
    return view('home', compact('sliders'));
}

public function showDashboard()
{
    // 1. Hitung total dari masing-masing tabel database
    $totalKajian = HasilPenelitian::count();
    $totalInovasi = Inovasi::count();
    $totalUsulanKajian = UsulanKajian::count();
    
    // 2. Untuk Total Pengunjung: 
    //    Biasanya data pengunjung diambil dari log atau tabel khusus.
    //    Contoh sederhana: ambil total baris dari tabel Pengunjung.
    $totalPengunjung = Berita::count(); 
    
    // 3. Kirim data ini ke View
    return view('nama_view_anda', [
        'totalKajian' => $totalKajian,
        'totalInovasi' => $totalInovasi,
        'totalUsulanKajian' => $totalUsulanKajian,
        'totalPengunjung' => $totalPengunjung,
    ]);
}
     
}
