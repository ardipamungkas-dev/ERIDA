{{-- Kami pertahankan ID dan Class asli agar style CSS Mentor tetap jalan --}}
<section id="hero" class="hero section dark-background p-0"> 
    
    {{-- Cek apakah ada data slider --}}
    @if($sliders->count() > 0)
        
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
            
            <div class="carousel-inner" style="height: 100vh;"> {{-- Pastikan tinggi carousel memenuhi layar --}}
                
                @foreach($sliders as $key => $slider)
                    {{-- Setiap Slide Membungkus Gambar & Teks --}}
                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }} h-100">
                        
                        {{-- 1. Gambar Background (Dinamis dari Storage) --}}
                        {{-- Style object-fit: cover agar gambar tidak gepeng tapi tetap full layar --}}
                        <img src="{{ asset('storage/' . $slider->gambar) }}" alt="" data-aos="fade-in" class="d-block w-100 h-100" style="object-fit: cover; position: absolute; top: 0; left: 0; z-index: 1;">

                        {{-- 2. Container Teks (Overlay di atas gambar) --}}
                        {{-- Kami gunakan posisi absolute & centering agar teks tetap di tengah seperti aslinya --}}
                        <div class="container position-relative h-100 d-flex flex-column justify-content-center align-items-center" style="z-index: 2;">
                            
                            {{-- Judul Dinamis --}}
                            @if($slider->judul)
                                <h2 data-aos="fade-up" data-aos-delay="100" class="text-center">{{ $slider->judul }}</h2>
                            @else
                                {{-- Judul Default jika di DB kosong --}}
                                <h2 data-aos="fade-up" data-aos-delay="100" class="text-center">E - RIDA<br>KOTA SUKABUMI</h2>
                            @endif

                            {{-- Deskripsi Statis (Bisa didinamiskan juga jika kolomnya ada di DB) --}}
                            <p data-aos="fade-up" data-aos-delay="200" class="text-center">Aplikasi Elektronik Riset dan Inovasi Daerah</p>
                            
                            {{-- Tombol Login --}}
                            

                        </div>
                    </div>
                @endforeach

            </div>

            {{-- Tombol Navigasi Kiri/Kanan (Opsional, hapus jika ingin bersih) --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" style="z-index: 3;">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" style="z-index: 3;">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>

        </div>

    @else
        {{-- TAMPILAN DEFAULT (FALLBACK) Jika Tidak Ada Data Slider di Database --}}
        {{-- Ini persis codingan awal Anda --}}
        <img src="assets/img/Bappeda.png" alt="" data-aos="fade-in" style="position: absolute; inset: 0; display: block; width: 100%; height: 100%; object-fit: cover; z-index: 1;">

        <div class="container position-relative" style="z-index: 2;">
            <h2 data-aos="fade-up" data-aos-delay="100">E - RIDA<br>KOTA SUKABUMI</h2>
            <p data-aos="fade-up" data-aos-delay="200">Aplikasi Elektronik Riset dan Inovasi Daerah</p>
           
        </div>
    @endif

</section>
<!-- End Hero Section -->