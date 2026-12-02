<section id="trainers-index" class="section trainers-index">

  <div class="container section-title" data-aos="fade-up">
    <p>Berita Terkini</p>
  </div><div class="container">
    <div class="row">

      @foreach ($beritaList as $berita)
      <div class="col-lg-4 col-md-6 d-flex align-items-stretch mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="member">
          <img src="{{ asset('storage/' . $berita->gambar) }}" class="img-fluid" alt="{{ $berita->judul }}">
          
          <div class="member-content">
            <h4><a href="#">{{ $berita->judul }}</a></h4>
            
            <p>
              {{ Str::limit(strip_tags($berita->isi), 100, '...') }}
            </p>
            
            <div class="mt-auto">
              <a href="{{ route('Informasi.Berita') }}" class="read-more">
                <span>Lihat Semua</span>
              </a>
            </div>
            
          </div>
        </div>
      </div>@endforeach

    </div>
  </div>

</section><!-- /Trainers Index Section -->