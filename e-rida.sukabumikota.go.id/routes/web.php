    <?php
    use App\Http\Controllers\Admin\IpkdFileController;
    use App\Http\Controllers\Admin\GaleriVideoController;
    use App\Http\Controllers\Admin\PengelolaFileController;
    use App\Http\Controllers\AgendaController;
    use App\Http\Controllers\Auth\LoginController;
    use App\Http\Controllers\BeritaController;
    use App\Http\Controllers\DataIndeksController;
    use App\Http\Controllers\DayaSaingDaerahController;
    use App\Http\Controllers\DefinisiController;
    use App\Http\Controllers\UsulanIdeController;
    use App\Http\Controllers\DinasController;
  
    use App\Http\Controllers\InovDaerah;
    use App\Http\Controllers\DokumenController;
    use App\Http\Controllers\FotoController;
    use App\Http\Controllers\HasilPenelitianController;
    use App\Http\Controllers\InovasiController;
    use App\Http\Controllers\InovDaerahController;
    use App\Http\Controllers\RegulasiController;
    use App\Http\Controllers\RindukController;
    use App\Http\Controllers\SelayangPandangController;
    use App\Http\Controllers\SliderController;
    use App\Http\Controllers\SopController;
    use App\Http\Controllers\StrukturOrganisasiController;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\UsulanKajianController;
    use App\Models\Berita;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Admin\AdminController;
    use App\Models\Slider;
    use App\Models\HasilPenelitian;         // Pastikan Model Kajian di-import
    use App\Models\Inovasi;        // Pastikan Model Inovasi di-import
    use App\Models\UsulanKajian;    // Pastikan Model UsulanKajian di-import
    use App\Models\Foto;      // Pastikan Model Pengunjung di-import (sesuaikan jika berbeda)

Route::get('/', function () {
    // 1. Ambil data Sliders
    $sliders = Slider::where('status', 'Publish')->latest()->get();

    // 2. Hitung Total Statistik
    // Ambil nilai dari database
    $prestasiList = Foto::latest()->take(3)->get();
    $totalKajian = HasilPenelitian::count();
    $totalInovasi = Inovasi::count();
    $totalUsulanKajian = UsulanKajian::count();
    $totalPengunjung = Berita::count(); 
          $beritaList = Berita::latest()->take(3)->get();// Gunakan Model yang relevan untuk pengunjung

    // 3. Kirim semua variabel ke View menggunakan compact()
    // Pastikan semua nama variabel di dalam compact() sama persis
    

    return view('home', compact(
        'sliders', 
        'totalKajian', 
        'totalInovasi', 
        'totalUsulanKajian', 
        'totalPengunjung',
        'prestasiList',
         'beritaList' // Kirim semua variabel yang dibutuhkan View
    ));
});





    Route::get('/profil/struktur', function () {
        return view('Profil.StrukturOrganisasi');
    })->name('Profil.StrukturOrganisasi');








    Route::get('/informasi/berita', function () {
        return view('Informasi.Berita');
    })->name('Informasi.Berita');

    Route::get('/informasi/regulasi', function () {
        return view('Informasi.Regulasi');
    })->name('Informasi.Regulasi');

    Route::get('/informasi/rinduk', function () {
        return view('Informasi.Rinduk');
    })->name('Informasi.Rinduk');

    
Route::get('forum/usulanide', [UsulanIdeController::class, 'indexPublic'])
    ->name('ForumKomunikasi.UsulanIde');

    Route::get('admin/forum/usulanide', [UsulanIdeController::class, 'index'])
        ->name('admin.forum.usulanide');

    Route::post('forum/usulanide', [UsulanIdeController::class, 'storePublic'])
        ->name('ForumKomunikasi.UsulanIde.storePublic');

    Route::put('forum/usulanide/{id}', [UsulanIdeController::class, 'update'])
        ->name('forum.usulanide.update');

    Route::delete('forum/usulanide/{id}', [UsulanIdeController::class, 'destroy'])
        ->name('forum.usulanide.delete');

      Route::post('admin/forum/usulanide/status/{id}', [UsulanIdeController::class, 'updateStatus'])->name('forum.usulanide');





  





    // Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    // Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/hayuleubeut', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/hayuleubeut', [LoginController::class, 'login']);

    Route::post('/waduhkaluar', [LoginController::class, 'logout'])->name('logout');

    // Admin area
    Route::get('/admin/home/dashboard', function () {
        return view('admin.home.dashboard');
    })->middleware('auth')->name('admin.home.dashboard');

    Route::get('/dinas/dashboard', function () {
        return view('dinas.dashboard');
    })->middleware('auth')->name('dinas.dashboard');

   



    Route::get('/admin/home/profil', [UserController::class, 'profile'])
            ->name('admin.home.profil');

Route::get('/dinas/profil', [DinasController::class, 'profile'])
            ->name('dinas.profil');

        
        // [POST] Update Data Diri
        Route::post('/admin/home/profil/update-profile', [UserController::class, 'updateProfile'])
            ->name('admin.home.update.profile');

            
        // [POST] Update Password
        Route::post('/admin/home/profil/update-password', [UserController::class, 'updatePassword'])
            ->name('admin.home.update.password');



    Route::get('/profil/definisi', [DefinisiController::class, 'indexPublic'])
        ->name('Profil.Definisi');

    Route::get('/admin/profile/definisi', [DefinisiController::class, 'index'])
        ->name('admin.profile.definisi');

    Route::post('/admin/profile/definisi', [DefinisiController::class, 'store'])
        ->name('admin.profile.definisi.store');

    Route::put('/admin/profile/definisi/{id}', [DefinisiController::class, 'update'])
        ->name('admin.profile.definisi.update');

    Route::delete('/admin/profile/definisi/{id}', [DefinisiController::class, 'destroy'])
        ->name('admin.profile.definisi.delete');



    Route::get('/profil/selayangpandang', [SelayangPandangController::class, 'indexPublic'])
        ->name('Profil.SelayangPandang');


    Route::get('/admin/profile/selayang', [SelayangPandangController::class, 'index'])
        ->name('admin.profile.selayang');

    Route::post('/admin/profile/selayang', [SelayangPandangController::class, 'store'])
        ->name('admin.profile.selayang.store');

    Route::put('/admin/profile/selayang/{id}', [SelayangPandangController::class, 'update'])
        ->name('admin.profile.selayang.update');

    Route::delete('/admin/profile/selayang/{id}', [SelayangPandangController::class, 'destroy'])
        ->name('admin.profile.selayang.delete');



    Route::get('/profil/struktur', [StrukturOrganisasiController::class, 'indexPublic'])
        ->name('Profil.StrukturOrganisasi');


    Route::get('/admin/profile/struktur', [StrukturOrganisasiController::class, 'index'])
        ->name('admin.profile.struktur');

    Route::post('/admin/profile/struktur', [StrukturOrganisasiController::class, 'store'])
        ->name('admin.profile.struktur.store');

    Route::put('/admin/profile/struktur/{id}', [StrukturOrganisasiController::class, 'update'])
        ->name('admin.profile.struktur.update');

    Route::delete('/admin/profile/struktur/{id}', [StrukturOrganisasiController::class, 'destroy'])
        ->name('admin.profile.struktur.delete');


    Route::get('/informasi/regulasi', [RegulasiController::class, 'indexPublic'])
        ->name('Informasi.Regulasi');


    Route::get('admin/informasi/regulasi', [RegulasiController::class, 'index'])
        ->name('admin.informasi.regulasi');

    Route::post('admin/informasi/regulasi', [RegulasiController::class, 'store'])
        ->name('admin.informasi.regulasi.store');

    Route::put('admin/informasi/regulasi/{id}', [RegulasiController::class, 'update'])
        ->name('admin.informasi.regulasi.update');

    Route::delete('admin/informasi/regulasi/{id}', [RegulasiController::class, 'destroy'])
        ->name('admin.informasi.regulasi.delete');


    Route::get('/informasi/sop', [SopController::class, 'indexPublic'])
        ->name('Informasi.SOP');

        Route::get('/inovasi/{id}', [InovasiController::class, 'showPublic'])
    ->name('Inovasi.Detail');


    Route::get('admin/informasi/sop', [SopController::class, 'index'])
        ->name('admin.informasi.sop');

    Route::post('admin/informasi/sop', [SopController::class, 'store'])
        ->name('admin.informasi.sop.store');

    Route::put('admin/informasi/sop/{id}', [SopController::class, 'update'])
        ->name('admin.informasi.sop.update');

    Route::delete('admin/informasi/sop/{id}', [SopController::class, 'destroy'])
        ->name('admin.informasi.sop.delete');


    Route::get('/informasi/agenda', [AgendaController::class, 'indexPublic'])
        ->name('Informasi.Agenda');

    Route::get('admin/informasi/agenda', [AgendaController::class, 'index'])
        ->name('admin.informasi.agenda');

    Route::get('/agenda/{slug}', [AgendaController::class, 'showPublic'])->name('Agenda.Detail');

    Route::post('admin/informasi/agenda', [AgendaController::class, 'store'])
        ->name('admin.informasi.agenda.store');

    Route::put('admin/informasi/agenda/{id}', [AgendaController::class, 'update'])
        ->name('admin.informasi.agenda.update');

    Route::delete('admin/informasi/agenda/{id}', [AgendaController::class, 'destroy'])
        ->name('admin.informasi.agenda.delete');


    Route::get('/informasi/rinduk', [RindukController::class, 'indexPublic'])
        ->name('Informasi.Rinduk');

    Route::get('admin/informasi/rinduk', [RindukController::class, 'index'])
        ->name('admin.informasi.rinduk');

    Route::post('admin/informasi/rinduk', [RindukController::class, 'store'])
        ->name('admin.informasi.rinduk.store');

    Route::put('admin/informasi/rinduk/{id}', [RindukController::class, 'update'])
        ->name('admin.informasi.rinduk.update');

    Route::delete('admin/informasi/rinduk/{id}', [RindukController::class, 'destroy'])
        ->name('admin.informasi.rinduk.delete');




    Route::get('/informasi/berita', [BeritaController::class, 'indexPublic'])
        ->name('Informasi.Berita');

    Route::get('admin/informasi/berita', [BeritaController::class, 'index'])
        ->name('admin.informasi.berita');

    Route::get('/berita/{slug}', [BeritaController::class, 'showPublic'])->name('Berita.Detail');



    Route::post('admin/informasi/berita', [BeritaController::class, 'store'])
        ->name('admin.informasi.berita.store');

    Route::put('admin/informasi/berita/{id}', [BeritaController::class, 'update'])
        ->name('admin.informasi.berita.update');

    Route::delete('admin/informasi/berita/{id}', [BeritaController::class, 'destroy'])
        ->name('admin.informasi.berita.delete');




        // --- 5. INOVASI (Folder: 'inovasi') ---
        

        // --- 6. KELITBANGAN (Folder: 'kelitbangan') ---
    Route::get('/kelitbangan/kajian', [DataIndeksController::class, 'indexPublic'])
    ->name('Kelitbangan.Kajian');

    Route::get('admin/kelitbangan/kajian', [DataIndeksController::class, 'index'])
        ->name('admin.kelitbangan.kajian');

    Route::post('admin/kelitbangan/kajian', [DataIndeksController::class, 'store'])
        ->name('admin.kelitbangan.kajian.store');

    Route::put('admin/kelitbangan/kajian/{id}', [DataIndeksController::class, 'update'])
        ->name('admin.kelitbangan.kajian.update');

    Route::delete('admin/kelitbangan/kajian/{id}', [DataIndeksController::class, 'destroy'])
        ->name('admin.kelitbangan.kajian.delete');



    Route::get('/kelitbangan/Hasilpenelitian', [HasilPenelitianController::class, 'indexPublic'])
    ->name('Kelitbangan.Hasilpenelitian');

    Route::get('admin/kelitbangan/hasilpenelitian', [HasilPenelitianController::class, 'index'])
        ->name('admin.kelitbangan.hasilpenelitian');

    Route::post('admin/kelitbangan/hasilpenelitian', [HasilPenelitianController::class, 'store'])
        ->name('admin.kelitbangan.hasilpenelitian.store');

    Route::put('admin/kelitbangan/hasilpenelitian/{id}', [HasilPenelitianController::class, 'update'])
        ->name('admin.kelitbangan.hasilpenelitian.update');

    Route::delete('admin/kelitbangan/hasilpenelitian/{id}', [HasilPenelitianController::class, 'destroy'])
        ->name('admin.kelitbangan.hasilpenelitian.delete');


    Route::get('/kelitbangan/Ruanglingkuo', [DataIndeksController::class, 'indexPublic'])
    ->name('Kelitbangan.Ruamglingkup');

    Route::get('admin/kelitbangan/ruanglingkup', [DataIndeksController::class, 'indexRuang'])
        ->name('admin.kelitbangan.ruanglingkup');

    Route::post('admin/kelitbangan/ruanglingkup', [DataIndeksController::class, 'storeRuang'])
        ->name('admin.kelitbangan.ruanglingkup.store');

    Route::put('admin/kelitbangan/ruanglingkup/{id}', [DataIndeksController::class, 'updateRuang'])
        ->name('admin.kelitbangan.ruanglingkup.update');

    Route::delete('admin/kelitbangan/ruanglingkup/{id}', [DataIndeksController::class, 'destroyRuang'])
        ->name('admin.kelitbangan.ruanglingkup.delete');
        


    Route::get('/kelitbangan/dataindeks', [DataIndeksController::class, 'indexPublic'])
        ->name('Kelitbangan.DataIndeks');

    Route::get('admin/kelitbangan/dataindex', [DataIndeksController::class, 'index'])
        ->name('admin.kelitbangan.dataindex');

    Route::post('admin/kelitbangan/dataindex', [DataIndeksController::class, 'store'])
        ->name('admin.kelitbangan.dataindex.store');

    Route::put('admin/kelitbangan/dataindex/{id}', [DataIndeksController::class, 'update'])
        ->name('admin.kelitbangan.dataindex.update');

    Route::delete('admin/kelitbangan/dataindex/{id}', [DataIndeksController::class, 'destroy'])
        ->name('admin.kelitbangan.dataindex.delete');


    Route::get('/inovasi', [InovasiController::class, 'indexPublic'])
        ->name('Inovasi');

    Route::get('admin/inovation/inovasi', [InovasiController::class, 'index'])
        ->name('admin.inovation.inovasi');

        Route::get('dinas/inovasi', [InovasiController::class, 'indexDinas'])
        ->name('dinas.inovasi');

    Route::post('admin/inovation/inovasi', [InovasiController::class, 'store'])
        ->name('admin.inovation.inovasi.store');

    Route::put('admin/inovation/inovasi/{id}', [InovasiController::class, 'update'])
        ->name('admin.inovation.inovasi.update');

    Route::delete('admin/inovation/inovasi/{id}', [InovasiController::class, 'destroy'])
        ->name('admin.inovation.inovasi.delete');

    ;
// --- INOVASI DAERAH (BARU) ---
    Route::get('/inovasi-daerah/export', [InovDaerahController::class, 'exportExcel'])->name('InovasiDaerah.Export');
    Route::get('/inovasi-daerah', [InovDaerahController::class, 'indexPublic'])->name('InovDaerah');
    Route::get('/inovasi-daerah/tambah', [InovDaerahController::class, 'create'])->name('InovDaerah.Create');
    Route::post('/inovasi-daerah/tambah', [InovDaerahController::class, 'store'])->name('InovDaerah.Store');

    Route::get('/inovasi-daerah/edit/{id}', [InovDaerahController::class, 'edit'])->name('InovDaerah.Edit');
    Route::put('/inovasi-daerah/edit/{id}', [InovDaerahController::class, 'update'])->name('InovDaerah.Update');
    Route::delete('/inovasi-daerah/{id}', [InovDaerahController::class, 'destroy'])->name('InovDaerah.Destroy');

    Route::get('/inovasi/{id}/indikator', [InovDaerahController::class, 'indikator'])->name('Indikator');
    Route::post('/inovasi/{id}/indikator/{no}/upload', [InovDaerahController::class, 'uploadIndikator'])->name('Upload');

    Route::get('/galeri/gambar', [FotoController::class, 'indexPublic'])
    ->name('Galeri.Gambar');

    Route::get('admin/galeri/gambar', [FotoController::class, 'index'])
        ->name('admin.galeri.gambar');

    Route::post('admin/galeri/gambar', [FotoController::class, 'store'])
        ->name('admin.galeri.gambar.store');

    Route::put('admin/galeri/gambar/{id}', [FotoController::class, 'update'])
        ->name('admin.galeri.gambar.update');

    Route::delete('admin/galeri/gambar/{id}', [FotoController::class, 'destroy'])
        ->name('admin.galeri.gambar.delete');


        Route::get('/admin/galeri/slider', [SliderController::class, 'index'])->name('admin.galeri.slider');
        Route::post('/admin/galeri/slider', [SliderController::class, 'store'])->name('admin.galeri.slider.store');
        Route::delete('/admin/galeri/slider/{id}', [SliderController::class, 'destroy'])->name('admin.galeri.slider.delete');
        
    Route::get('galeri/video', [GaleriVideoController::class, 'indexPublic'])
    ->name('Galeri.Video');

    Route::get('admin/galeri/video', [GaleriVideoController::class, 'index'])
        ->name('admin.galeri.video');

    Route::post('admin/galeri/video', [GaleriVideoController::class, 'store'])
        ->name('admin.galeri.video.store');

    Route::put('admin/galeri/video/{id}', [GaleriVideoController::class, 'update'])
        ->name('admin.galeri.video.update');

    Route::delete('admin/galeri/video/{id}', [GaleriVideoController::class, 'destroy'])
        ->name('admin.galeri.video.delete');



    Route::get('forum/usulankajian', [UsulanKajianController::class, 'indexPublic'])
    ->name('ForumKomunikasi.UsulanKajian');

    Route::get('admin/forum/usulankajian', [UsulanKajianController::class, 'index'])
        ->name('admin.forum.usulankajian');

    Route::post('forum/usulankajian', [UsulanKajianController::class, 'storePublic'])
        ->name('ForumKomunikasi.UsulanKajian.storePublic');

    Route::put('forum/usulankajian/{id}', [UsulanKajianController::class, 'update'])
        ->name('forum.usulankajian.update');

    Route::delete('forum/usulankajian/{id}', [UsulanKajianController::class, 'destroy'])
        ->name('forum.usulankajian.delete');

      Route::post('admin/forum/usulankajian/status/{id}', [UsulanKajianController::class, 'updateStatus'])->name('forum.usulankajian');

// --- PUBLIC DOKUMEN ---
Route::get('/dokumen', [DokumenController::class, 'indexPublic'])->name('Dokumen.Index');
Route::get('/dokumen/{id}', [DokumenController::class, 'showPublic'])->name('Dokumen.Detail');

// --- ADMIN DOKUMEN (Didefinisikan secara individual seperti Usulan Kajian) ---

// [GET] Halaman Daftar Admin
Route::get('admin/dokumen', [DokumenController::class, 'index'])
    ->name('admin.dokumen.dokumen');

// [POST] Operasi Store/Tambah (Menggunakan path publik namun nama route admin)
Route::post('/dokumen', [DokumenController::class, 'store'])
    ->name('admin.dokumen.dokumen.store');

// [PUT] Operasi Update
Route::put('admin/dokumen/{id}', [DokumenController::class, 'update'])
    ->name('admin.dokumen.dokumen.update');

// [DELETE] Operasi Delete
Route::delete('admin/dokumen/{id}', [DokumenController::class, 'destroy'])
    ->name('admin.dokumen.dokumen.delete');
        

    // [GET] Menampilkan daftar user
Route::get('admin/user', [UserController::class, 'index'])
    ->name('admin.user.user')->middleware('auth');

// [POST] Menyimpan user baru (Create/Store)
Route::post('admin/user', [UserController::class, 'store'])
    ->name('admin.user.user.store')->middleware('auth');

// [PUT] Memperbarui user yang sudah ada (Update)
Route::put('admin/user/{id}', [UserController::class, 'update'])
    ->name('admin.user.user.update')->middleware('auth');

// [DELETE] Menghapus user (Delete)
Route::delete('admin/user/{id}', [UserController::class, 'destroy'])
    ->name('admin.user.user.delete')->middleware('auth');

            Route::get('/admin/forum/usulanpenelitian', function () {
                return view('admin.forum.usulanpenelitian');
            })->name('admin.forum.usulanpenelitian');


            Route::get('/admin/setting/footer', function () {
                return view('admin.setting.footer');
            })->name('admin.setting.footer');

            Route::get('/admin/setting/logo', function () {
                return view('admin.setting.logo');
            })->name('admin.setting.logo');

            Route::get('/admin/setting/menu', function () {
                return view('admin.setting.menu');
            })->name('admin.setting.menu');

            Route::get('/admin/setting/referensi', function () {
                return view('admin.setting.referensi');
            })->name('admin.setting.referensi');


            
           

            Route::get('/admin/user/userakses', function () {
                return view('admin.user.userakses');
            })->name('admin.user.userakses');



            

            


Route::get('inovdaerah', [IpkdFileController::class, 'indexPublic'])
        ->name('tugas.inovdaerah');

// --- Rute Admin ---
Route::get('InovDaerah', [IpkdFileController::class, 'index'])
        ->name('admin.tugas.InovDaerah');

    // [POST] Menyimpan data IPKD baru (Create/Store)
    // Digunakan oleh form saat menambahkan data baru
    Route::post('inovdaerah', [IpkdFileController::class, 'store'])
        ->name('admin.tugas.InovDaerah.store');

    // [PUT] Memperbarui data IPKD yang sudah ada (Update)
    // Digunakan oleh form saat mengubah data yang sudah ada (membutuhkan ID)
    Route::put('inovdaerah/{ipkdFile}', [IpkdFileController::class, 'update'])
        ->name('admin.tugas.InovDaerah.update');

    // [DELETE] Menghapus data IPKD (Delete)
    // Digunakan oleh tombol hapus (membutuhkan ID)
    Route::delete('inovdaerah/{ipkdFile}', [IpkdFileController::class, 'destroy'])
        ->name('admin.tugas.InovDaerah.delete');



Route::get('pengelola', [PengelolaFileController::class, 'indexPublic'])
        ->name('tugas.pengelola');

// --- Rute Admin ---
Route::get('Pengelola', [PengelolaFileController::class, 'index'])
        ->name('admin.tugas.Pengelola');

    // [POST] Menyimpan data IPKD baru (Create/Store)
    // Digunakan oleh form saat menambahkan data baru
    Route::post('pengelola', [PengelolaFileController::class, 'store'])
        ->name('admin.tugas.Pengelola.store');

    // [PUT] Memperbarui data IPKD yang sudah ada (Update)
    // Digunakan oleh form saat mengubah data yang sudah ada (membutuhkan ID)
 Route::put('pengelola/{pengelolaFile}', [PengelolaFileController::class, 'update'])
    ->name('admin.tugas.Pengelola.update');
// Untuk Delete juga harus disamakan
Route::delete('pengelola/{pengelolaFile}', [PengelolaFileController::class, 'destroy'])
    ->name('admin.tugas.Pengelola.delete');

    Route::get('/dayasaing', [DayaSaingDaerahController::class, 'indexPublic'])->name('tugas.dayasaingdaerah');
    Route::get('/dayasaingadmin', [DayaSaingDaerahController::class, 'index'])->name('admin.tugas.dayasaing');
    Route::post('/store', [DayaSaingDaerahController::class, 'store'])->name('admin.tugas.dayasaing.store');
    Route::delete('/{id}', [DayaSaingDaerahController::class, 'destroy'])->name('admin.tugas.dayasaing.destroy');


            Route::get('/tugas/pengpemdaerah', function () {
                return view('tugas.pengpemdaerah');
            })->name('tugas.pengpemdaerah');

            Route::get('/tugas/inkukeb', function () {
                return view('tugas.inkukeb');
            })->name('tugas.inkukeb');

            Route::get('/tugas/inkukel', function () {
                return view('tugas.inkukel');
            })->name('tugas.inkukel');

            Route::get('/tugas/inpemkel', function () {
                return view('tugas.inpemkel');
            })->name('tugas.inpemkel');

               Route::get('/tugas/indekspengekeudaerah', function () {
                return view('tugas.indekspengekeudaerah');
            })->name('tugas.indekspengekeudaerah');