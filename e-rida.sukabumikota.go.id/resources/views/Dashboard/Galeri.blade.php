  <!-- Courses Section -->
   <section id="trainers-index" class="section trainers-index">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        
        <p>Galeri Prestasi</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row">

           @foreach ($prestasiList as $prestasi)
          <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
           
          <div class="member">
                 <img src="{{ asset('storage/' . $prestasi->file_foto) }}" 
                              class="img-fluid" alt="{{ $prestasi->judul }}">   
                <div class="member-content">
                   <div class="prestasi-info">

                  <b> <a >{{ $prestasi->judul }}</a> </b>

                   <p><a >{{ $prestasi->deskripsi }}</a></p>  
                 <a href="{{ route('Galeri.Gambar') }}" class="read-more"><span>Lihat Semua</span></i></a>
                   
        
                        </div>     
                    </div>
                </div>
                </div>
                
            @endforeach
    </section><!-- /Courses Section -->