@extends('layouts.layout')

@section('title', 'Definisi')

@section('content')

<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>Definisi<br></h1>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->


    <!-- About Us Section -->
    <section id="about-us" class="section about-us">

      <div class="container">

        <div class="row gy-4">

          {{-- ========================================
               STATIC CONTENT (TIDAK DIHAPUS)
          ========================================= --}}
          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
            <h3>Definisi</h3>
            <p>
              Kelitbangan adalah rangkaian kegiatan ilmiah yang bertujuan menghasilkan pemahaman baru dan 
              mengembangkan penerapan praktis nilai dan konteks ilmu pengetahuan yang baru, atau cara baru dalam 
              rangka penyelenggaraan pemerintahan dalam negeri di lingkungan Kementerian Dalam Negeri (Kemendagri) 
              dan pemerintahan daerah. Didalam kegiatan kelitbangan terdapat beberapa tahapan pengkajian yang 
              meliputi Penelitian daerah, Pengembangan daerah dan Inovasi daerah.
            </p>
          </div>

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
            <h3>Penelitian Daerah</h3>
            <p>
              Penelitian adalah kegiatan yang dilakukan menurut kaidah dan metode ilmiah secara sistematis untuk 
              memperoleh informasi, data, dan keterangan yang berkaitan dengan pemahaman dan pembuktian kebenaran 
              atau ketidakbenaran suatu asumsi dan/atau hipotesis di bidang ilmu pengetahuan dan teknologi terkait 
              dengan penyelenggaraan pemerintahan dalam negeri dan menarik kesimpulan ilmiah bagi keperluan kemajuan 
              kebijakan pemerintahan
            </p>
          </div>

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
            <h3>Pengembangan Daerah</h3>
            <p>
              Pengembangan adalah kegiatan ilmu pengetahuan dan teknologi yang bertujuan memanfaatkan kaidah dan 
              teori ilmu pengetahuan yang terbukti kebenarannya untuk meningkatkan fungsi, manfaat, dan aplikasi 
              ilmu pengetahuan yang telah ada, atau menghasilkan teknologi baru yang terkait dengan penyelenggaraan 
              pemerintahan dalam negeri
            </p>
          </div>

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
            <h3>Inovasi Daerah</h3>
            <p>
              Inovasi Daerah adalah semua bentuk pembaharuan dalam penyelenggaraan Pemerintahan Daerah yang 
              bertujuan untuk meningkatkan kinerja penyelenggaraan Pemerintahan Daerah dengan sasaran untuk 
              mempercepat terwujudnya kesejahteraan masyarakat.
            </p>
          </div>


          {{-- ========================================
                 DYNAMIC CONTENT DARI DATABASE
          ========================================= --}}
          @if(isset($definisis) && count($definisis) > 0)

              @foreach($definisis->chunk(2) as $chunk)
                  @foreach($chunk as $item)
                      <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
                          <h3>{{ $item->judul }}</h3>
                          <p>{!! nl2br(e($item->deskripsi)) !!}</p>
                      </div>
                  @endforeach
              @endforeach

          @endif

        </div>

      </div>

    </section><!-- /About Us Section -->

</main>

@endsection
