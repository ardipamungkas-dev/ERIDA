<style>
    /* Definisi Warna Merah Maroon untuk Angka */
    .text-maroon {
        color: #7B1F34 !important;
        font-weight: 700;
        font-size: 2.5rem; /* Menjaga ukuran tetap besar */
    }
</style>

<section id="counts" class="section counts light-background color ">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

            <div class="row">
                <div class="col-lg-3 col-md-6 text-center">
                    {{-- Mengganti text-success dengan text-maroon --}}
                    <h2 class="text-maroon">{{ $totalKajian }}</h2> 
                    <p>Total Kajian</p>
                </div>

                <div class="col-lg-3 col-md-6 text-center ">
                    {{-- Mengganti text-success dengan text-maroon --}}
                    <h2 class="text-maroon">{{ $totalInovasi }}</h2> 
                    <p>Total Inovasi</p>
                </div>

                <div class="col-lg-3 col-md-6 text-center">
                    {{-- Mengganti text-success dengan text-maroon --}}
                    <h2 class="text-maroon">{{ $totalUsulanKajian }}</h2> 
                    <p>Total Usulan Kajian</p>
                </div>

                <div class="col-lg-3 col-md-6 text-center color ">
                    {{-- Mengganti text-success dengan text-maroon --}}
                    <h2 class="text-maroon">{{ $totalPengunjung }}</h2>
                    <p>Berita</p>
                </div>
            </div>

        </div>

    </div>

</section>