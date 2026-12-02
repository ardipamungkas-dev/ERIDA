<?php

namespace App\Http\Controllers;


use App\Models\Berita;
use App\Models\Foto;
use App\Models\HasilPenelitian;
use App\Models\Inovasi;
use App\Models\UsulanKajian;
use Illuminate\Http\Request;
use App\Models\Slider;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
    $prestasiList = Foto::latest()->take()->get();
    $totalKajian = HasilPenelitian::count();
    $totalInovasi = Inovasi::count();
    $totalUsulanKajian = UsulanKajian::count();
    
    // 2. Untuk Total Pengunjung: 
    //    Biasanya data pengunjung diambil dari log atau tabel khusus.
    //    Contoh sederhana: ambil total baris dari tabel Pengunjung.
    $totalPengunjung = Berita::count(); 
      $beritaList = Berita::latest()->take()->get();
    
    // 3. Kirim data ini ke View
    return view('home', [
        'totalKajian' => $totalKajian,
        'totalInovasi' => $totalInovasi,
        'totalUsulanKajian' => $totalUsulanKajian,
        'totalPengunjung' => $totalPengunjung,
        'prestasiList'=> $prestasiList,
        'beritaList'=> $beritaList,
    ]);
}
    
    

    public function index1()
    {
        // Mengambil slider yang statusnya 'Publish', urutkan dari yang terbaru
        $sliders = Slider::where('status', 'Publish')->latest()->get();

      

        // Mengirim data $sliders ke view 'home'
        return view('admin.dashboard', compact('sliders'));
    }

   // 1. Hitung total dari masing-masing tabel database
    
     
};

