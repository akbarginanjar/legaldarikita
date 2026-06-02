@extends('layouts.member')

@section('js')
    <!-- Make sure you put this AFTER Leaflet's CSS -->
    <script src="https://unpkg.com/leaflet@1.3.1/dist/leaflet.js"
        integrity="sha512-/Nsx9X4HebavoBvEBuyp3I7od5tA0UzAxs+j83KgC8PU0kgB4XiK4Lfe4y4cgBtaRJQEIFCW+oC506aPT2L1zw=="
        crossorigin=""></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.4.1/dist/leaflet.markercluster.js"></script>
@endsection


@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/boxicons/2.1.0/css/animations.min.css" integrity="sha512-GKHaATMc7acW6/GDGVyBhKV3rST+5rMjokVip0uTikmZHhdqFWC7fGBaq6+lf+DOS5BIO8eK6NcyBYUBCHUBXA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @php
        use Illuminate\Support\Facades\Http;
        use App\Models\Tb_tentang;
        use App\Models\Tb_keuntungan;
        use App\Models\Tb_pertanyan;
        use App\Models\Produk;
        use App\Models\Tb_artikel;
        use App\Models\Tb_slide;
        use Illuminate\Support\Carbon;
        use App\Models\Tb_setting;
        use App\Models\Tb_program_donasi;
        use App\Models\Tb_testimoni;
        $setting = Tb_setting::find(1);
        $tentang = Tb_tentang::find(1);
        $keuntungan = Tb_keuntungan::find(1);
        $pertanyaan = Tb_pertanyan::all();
        $artikel = Tb_artikel::orderBy('created_at', 'desc')->paginate(8);
        $program_donasi = Tb_program_donasi::orderBy('created_at', 'desc')->paginate(4);
        $produk = Produk::orderBy('created_at', 'desc')->paginate(8);
        $testimoni = Tb_testimoni::orderBy('created_at', 'desc')->get();
        $slide = Tb_slide::all();
    @endphp

<style>
    .whatsapp-float {
        position: fixed;
        width: 60px;
        height: 60px;
        bottom: 70px;
        right: 20px;
        background-color: #25d366;
        color: white;
        border-radius: 50px;
        text-align: center;
        font-size: 30px;
        box-shadow: 2px 2px 3px rgba(0, 0, 0, 0.64);
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .whatsapp-float:hover {
        background-color: #128c3b;
        color: white;
    }
    </style>
    <!-- ======= Hero Section ======= -->
    <br><br><br>

    <a href="https://wa.me/{{$setting->call_us}}" 
   class="whatsapp-float" 
   target="_blank">
   <i class="bi bi-whatsapp"></i>
</a>

    {{-- <div class="">
        <div id="carouselExampleControls" class="carousel slide mb-5 " data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($slide as $key => $item)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ asset('images/slide/' . $item->gambar) }}" class="" style="width: 100%;" alt="...">
                </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div> --}}

    <section id="hero" class="d-flex align-items-center">

    <div class="container">
      <div class="row">
        <div class="col-lg-7 d-flex flex-column justify-content-center pt-4 pt-lg-0 order-2 order-lg-1" data-aos="fade-up" data-aos-delay="200">
          <h1>Solusi Urus Legal Usaha dengan Mudah, Hemat, dan Cepat</h1>
          <h2>Didukung oleh tim profesional dan berpengalaman, kami siap memastikan legalitas bisnis Anda aman, sah, dan sesuai regulasi yang berlaku.</h2>
          <div class="d-flex justify-content-center justify-content-lg-start">
            <a href="https://wa.me/{{ $setting->call_us }}" class="btn-get-started scrollto">Hubungi Kami</a>
            {{-- <a href="https://www.youtube.com/watch?v=2dpxpF3ryRA" class="glightbox btn-watch-video"><i class="bi bi-play-circle"></i><span>Watch Video</span></a> --}}
          </div><br>
        </div>
        <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-in" data-aos-delay="200">
          <img src="{{ asset('images/hero-legal.jpeg') }}" class="img-fluid animated" style="border-radius: 50px;" alt="">
        </div>
      </div>
    </div>

  </section>

    <div class="container">

        <section id="about" class="about">
        <div class="container" data-aos="fade-up">
  
          <div class="section-title">
            <h2>Tentang Kami</h2>
          </div>
  
          LEGALDK – Legalitas Kita adalah mitra terpercaya untuk pengurusan legalitas usaha Anda. Kami membantu proses pendirian dan perubahan badan usaha secara online, tanpa ribet datang ke kantor, dengan estimasi pengerjaan 3–6 hari kerja.
  
        </div>
      </section>

        <section id="faq" class="faq">

            <div class="container" data-aos="fade-up">

                <header class="section-header  text-center">
                    <h2>Legal Dari Kita</h2>
                    <p>Kenapa Memilih LEGALDK?</p>
                </header>
<br>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="accordion accordion-flush" id="faqlist1">
                            @foreach ($pertanyaan as $item)
                                @if ($item->id <= 3)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#faq-content-{{ $item->id }}">
                                                {{ $item->pertanyaan }}
                                            </button>
                                        </h2>
                                        <div id="faq-content-{{ $item->id }}" class="accordion-collapse collapse"
                                            data-bs-parent="#faqlist1">
                                            <div class="accordion-body">
                                                {{ $item->jawaban }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-6">

                        <div class="accordion accordion-flush" id="faqlist2">
                            @foreach ($pertanyaan as $item)
                                @if ($item->id > 4)
                                    <div class="accordion-item">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#faq2-content-{{ $item->id }}">
                                                {{ $item->pertanyaan }}
                                            </button>
                                        </h2>
                                        <div id="faq2-content-{{ $item->id }}" class="accordion-collapse collapse"
                                            data-bs-parent="#faqlist2">
                                            <div class="accordion-body">
                                                {{ $item->jawaban }}
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach

                        </div>
                    </div>

                </div>

            </div>

        </section>

        <section id="services" class="services section-bg">
            <div class="container" data-aos="fade-up">

                <header class="section-header  text-center">
                <p class="mb-3">Layanan Kami</p>
                <h2>Pilihan layanan legalitas usaha dengan harga transparan dan proses cepat</h2>
                </header>

                <div class="row mt-5">

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">PT Perorangan</h4>
                    <p>Pendirian PT Perorangan untuk pelaku usaha individu.</p>
                    <strong>Rp 750.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">PT Standar</h4>
                    <p>Paket pendirian & perubahan PT standar.</p>
                    <strong>Rp 4.000.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">PT Premium</h4>
                    <p>Layanan PT premium dengan fasilitas lengkap.</p>
                    <strong>Rp 5.500.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">PT PMA</h4>
                    <p>Pendirian PT Penanaman Modal Asing.</p>
                    <strong>Rp 8.000.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">CV Standar</h4>
                    <p>Paket pendirian CV standar.</p>
                    <strong>Rp 2.750.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">CV Premium</h4>
                    <p>Paket CV premium dengan layanan tambahan.</p>
                    <strong>Rp 4.000.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">Yayasan</h4>
                    <p>Pendirian & perubahan yayasan.</p>
                    <strong>Rp 3.000.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">Firma & Persekutuan</h4>
                    <p>Pendirian firma & persekutuan perdata.</p>
                    <strong>Rp 2.750.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">Perkumpulan</h4>
                    <p>Pendirian & perubahan perkumpulan.</p>
                    <strong>Rp 3.000.000</strong>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 d-flex align-items-stretch mt-4" data-aos="zoom-in">
                    <div class="icon-box w-100">
                    
                    <h4 class="text--primary">Koperasi</h4>
                    <p>Pendirian & perubahan koperasi.</p>
                    <strong>Rp 4.000.000</strong>
                    </div>
                </div>

                </div>

            </div>
            </section>

            <div class="" style="margin-top: 70px;">
            <div class="card border-0 text-white">
                <img src="{{ asset('images/bussines.jpeg') }}" style="height: 250px; object-fit: cover; border-radius: 15px;" class="card-img"
                    alt="...">
                <div class="card-img-overlay" style=" background: rgba(0, 0, 0, 0.459); border-radius: 15px;">
                    <div class="container mt-5">
                        <center>
                            <h5 class="h2"><b>Hubungi Kami</b></h5>
              <p> Ingin usaha Anda legal tanpa ribet? Percayakan pengurusan legalitas bisnis Anda kepada tim profesional kami. Konsultasi gratis, proses cepat, dan harga transparan. Hubungi kami sekarang!</p>
<a href="https://wa.me/{{ $setting->call_us }}" class="btn btn-light btn-lg " style="border-radius: 30px">Hubungi Kami</a>                            
                        </center>
                    </div>
                </div>
            </div>
        </div>

   <!--     <div class="card mb-5 mt-5" style="border-radius: 15px;">
            <div class="p-4">
                <h4 style="color: #FF6602;"><b> INTRODUCTION </b></h4>
                <div>PT. Synthesa Group Indonesia (SGI) menjadi
                    organisasi yang melahirkan karya Inovatif demi <br>
                    kemajukan bangsa baik dibidang SDM, Teknologi
                    dan Pendidikan.</div> <br>
                    <div class="">PT. SGI memiliki Tagline <b>“Growing Together
                        Achieving Goals” </b></div>
            </div>
        </div> -->
        {{-- <br>
            <div class="d-flex justify-content-between mb-3">
                <h4><b>Mitra Kampus</b></h4>
                <div>
                    <button class="btn btn-outline-primary me-2" onclick="scrollKiri()">←</button>
                    <button class="btn btn-outline-primary" onclick="scrollKanan()">→</button>
                </div>
            </div>
          
            <div id="scrollContainer" class="d-flex overflow-auto ">
                @foreach ($produk as $item)
                    <div class="card me-3 shadow-sm col-3" style="min-width: 310px; border-radius: 15px;">
                        <div class="card-body">
                            <img src="{{$item->cover()}}" class="" style="height: 200px; width: 100%; object-fit: cover; border-radius: 15px;" alt="">
                            <h5 class="mt-3"><b>{{$item->nama}}</b></h5>
                            <div>{!! Str::limit($item->deskripsi, 70) !!}</div>
                            <a href="/produk/{{ $item->slug }}" class="readmore stretched-link mt-auto"
                                style="margin-top: 50px;"><span>Lihat
                                    Selengkapnya</span><i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                @endforeach
          </div>
          
          <script>
            const scrollContainer = document.getElementById('scrollContainer');
          
            function scrollKiri() {
              scrollContainer.scrollBy({ left: -300, behavior: 'smooth' });
            }
          
            function scrollKanan() {
              scrollContainer.scrollBy({ left: 300, behavior: 'smooth' });
            }
          </script>
          <br><br> --}}

          <br><br>

          <section id="recent-blog-posts" class="recent-blog-posts">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Terbaru</h2>
                    <p>Artikel</p>
                </header>
                <br>

                <div class="row">
                    @foreach ($artikel as $item)
                    @if ($item->id_kategori_konten == 1)
                        <div class="col-lg-6 mb-4">
                            <div class="card border-0 shadow" style="border-radius: 20px;">
                                <div class="row g-0">
                                <!-- Gambar -->
                                <div class="col-md-5">
                                    <img src="{{$item->gambar()}}" class="img-fluid h-100 w-100" style="border-top-left-radius: 15px; border-bottom-left-radius: 15px;">
                                </div>

                                <!-- Konten -->
                                <div class="col-md-7">
                                    <div class="card-body">
                                    <h5 class="card-title fw-bold">{!! Str::limit($item->judul, 50) !!}</h5>
                                    <p class="card-text">
                                        {!! Str::limit($item->teks, 120) !!}
                                    </p>
                                    <div class="d-flex gap-2 mt-4">
                                        <a href="/artikel/{{ $item->kategoriArtikel->slug }}/{{ $item->slug }}" class="btn btn-info text-white" style="border-radius: 20px">
                                        Baca Selengkapnya
                                        </a>
                                    </div>
                                    </div>
                                </div>
                                </div>
                            </div>                    
                        </div>
                    @endif
                    @endforeach
                </div>

                <center>
                    <a href="/artikel" class="btn btn-outline-primary col-sm-3 mt-3">Lihat Semua Artikel</a>
                </center>

            </div>

        </section>
    <!--      
        <div id="clients" class="clients">

            <div class="container" data-aos="fade-up">
      
              <header class="section-header text-center">
                <h2>Our Clients</h2>
                <p>Mitra kami</p>
              </header>
              <br>
      
              <div class="clients-slider swiper">
                <div class="swiper-wrapper align-items-center">
                  <div class="swiper-slide"><img src="{{ asset('assets/frontend/assets/img/clients/client-1.png') }}" class="img-fluid" alt=""></div>
                  <div class="swiper-slide"><img src="{{ asset('assets/frontend/assets/img/clients/client-2.png') }}" class="img-fluid" alt=""></div>
                  <div class="swiper-slide"><img src="{{ asset('assets/frontend/assets/img/clients/client-3.png') }}" class="img-fluid" alt=""></div>
                  <div class="swiper-slide"><img src="{{ asset('assets/frontend/assets/img/clients/client-4.png') }}" class="img-fluid" alt=""></div>
                  <div class="swiper-slide"><img src="{{ asset('assets/frontend/assets/img/clients/client-5.png') }}" class="img-fluid" alt=""></div>
                  <div class="swiper-slide"><img src="{{ asset('assets/frontend/assets/img/clients/client-6.png') }}" class="img-fluid" alt=""></div>
                  <div class="swiper-slide"><img src="{{ asset('assets/frontend/assets/img/clients/client-7.png') }}" class="img-fluid" alt=""></div>
                  <div class="swiper-slide"><img src="{{ asset('assets/frontend/assets/img/clients/client-8.png') }}" class="img-fluid" alt=""></div>
                </div>
                {{-- <div class="swiper-pagination"></div> --}}
              </div>
            </div>
      -->
        </div>
    </div>


    <main id="main">

<br><br>
<hr>
<br><br>
<div class="container">

    <style>
    .testimonial-quote {
      font-style: italic;
      font-size: 1rem;
    }
    .profile-img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #00a859;
    }
  </style>
    <div class="row mt-5 mb-5">
        <div class="col-sm">
            <div id="testimoniCarousel" class="carousel slide" data-bs-ride="carousel">
                <center>
                    <div class="carousel-inner">
                        @foreach ($testimoni as $key => $itemTestimoni)
                        <!-- Slide 1 -->
                        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                            <img src="{{$itemTestimoni->foto()}}" alt="Sarifudin Sapari" class="profile-img mb-3">
                            <h5 class="fw-bold">{{$itemTestimoni->nama}}</h5>
                            <p class="text-muted">{{$itemTestimoni->jabatan}}</p>
                            <p class="testimonial-quote">
                                {{$itemTestimoni->kutipan}}
                            </p>
                            <br>
                        </div>
                        @endforeach
                        
                    </div>
                </center>
                
                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#testimoniCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-primary rounded-circle"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimoniCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-primary rounded-circle"></span>
                </button>
                
                
            </div>
        </div>
    </div>
</div>





        <!-- ======= Features Section ======= -->
        {{-- <section id="features" class="features">

            <div class="container" data-aos="fade-up">

                <header class="section-header">

                    <p>Keuntungan Berlangganan</p>
                </header>

                <div class="row">

                    <div class="col-lg-6">
                        <img src="{{ $keuntungan->gambar() }}" class="img-fluid" alt="">
                    </div>

                    <div class="col-lg-6 mt-5 mt-lg-0 d-flex">
                        <div class="row align-self-center gy-4">

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="200">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-check"></i>
                                    <h3>{{ $keuntungan->teks1 }}</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="300">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-check"></i>
                                    <h3>{{ $keuntungan->teks2 }}</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="400">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-check"></i>
                                    <h3>{{ $keuntungan->teks3 }}</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="500">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-check"></i>
                                    <h3>Game Pembelajaran</h3>
                                    <h3>{{ $keuntungan->teks4 }}</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="600">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-check"></i>
                                    <h3>{{ $keuntungan->teks5 }}</h3>
                                </div>
                            </div>

                            <div class="col-md-6" data-aos="zoom-out" data-aos-delay="700">
                                <div class="feature-box d-flex align-items-center">
                                    <i class="bi bi-check"></i>
                                    <h3>{{ $keuntungan->teks6 }}</h3>
                                </div>
                            </div>

                        </div>
                    </div>

                </div> 

            </div>

        </section> --}}
        <!-- End Features Section -->


        {{-- <section id="recent-blog-posts" class="recent-blog-posts">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Blog</h2>
                    <p>Produk Dan Layanan Kami</p>
                </header>

                <div class="row">
                    @foreach ($produk as $data_produk)
                        <div class="col-lg-4 mb-4">
                            <div class="post-box">
                                <div class=""><img src="{{ $data_produk->cover() }}"
                                        style="width: 100%; height: 150px; object-fit: cover;" class=""
                                        alt="">
                                </div>
                                <h3 class="post-title">{{ $data_produk->nama }}
                                </h3>
                                <div class="">{!! Str::limit($data_produk->deskripsi, 30) !!}</div>
                                <a href="/produk/{{ $data_produk->slug }}" class="readmore stretched-link mt-auto"
                                    style="margin-top: 50px;"><span>Lihat
                                        Selengkapnya</span><i class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach


                </div>

            </div>

        </section> --}}

        {{-- <section id="recent-blog-posts" class="recent-blog-posts">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Blog</h2>
                    <p>Recent posts form our Blog</p>
                </header>

                <div class="row">

                    <div class="col-lg-3">
                        <div class="post-box">
                            <div class="post-img"><img src="{{ asset('assets/frontend/assets/img/blog/blog-1.jpg') }}"
                                    class="img-fluid" alt=""></div>
                            <span class="post-date">Tue, September 15</span>
                            <h3 class="post-title">Eum ad dolor et. Autem aut fugiat debitis voluptatem consequuntur sit
                            </h3>
                            <a href="blog-single.html" class="readmore stretched-link mt-auto"><span>Read More</span><i
                                    class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="post-box">
                            <div class="post-img"><img src="{{ asset('assets/frontend/assets/img/blog/blog-2.jpg') }}"
                                    class="img-fluid" alt=""></div>
                            <span class="post-date">Fri, August 28</span>
                            <h3 class="post-title">Et repellendus molestiae qui est sed omnis voluptates magnam</h3>
                            <a href="blog-single.html" class="readmore stretched-link mt-auto"><span>Read More</span><i
                                    class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="post-box">
                            <div class="post-img"><img src="{{ asset('assets/frontend/assets/img/blog/blog-3.jpg') }}"
                                    class="img-fluid" alt=""></div>
                            <span class="post-date">Mon, July 11</span>
                            <h3 class="post-title">Quia assumenda est et veritatis aut quae</h3>
                            <a href="blog-single.html" class="readmore stretched-link mt-auto"><span>Read More</span><i
                                    class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="post-box">
                            <div class="post-img"><img src="{{ asset('assets/frontend/assets/img/blog/blog-3.jpg') }}"
                                    class="img-fluid" alt=""></div>
                            <span class="post-date">Mon, July 11</span>
                            <h3 class="post-title">Quia assumenda est et veritatis aut quae</h3>
                            <a href="blog-single.html" class="readmore stretched-link mt-auto"><span>Read More</span><i
                                    class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>

                </div>

            </div>

        </section> --}}
        <!-- End Recent Blog Posts Section -->






        







        <!-- ======= Portfolio Section ======= -->
        {{-- <section id="portfolio" class="portfolio">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Portfolio</h2>
                    <p>Check our latest work</p>
                </header>

                <div class="row" data-aos="fade-up" data-aos-delay="100">
                    <div class="col-lg-12 d-flex justify-content-center">
                        <ul id="portfolio-flters">
                            <li data-filter="*" class="filter-active">All</li>
                            <li data-filter=".filter-app">App</li>
                            <li data-filter=".filter-card">Card</li>
                            <li data-filter=".filter-web">Web</li>
                        </ul>
                    </div>
                </div>

                <div class="row gy-4 portfolio-container" data-aos="fade-up" data-aos-delay="200">

                    <div class="col-lg-4 col-md-6 portfolio-item filter-app">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-1.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>App 1</h4>
                                <p>App</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-1.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="App 1"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-web">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-2.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Web 3</h4>
                                <p>Web</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-2.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="Web 3"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-app">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-3.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>App 2</h4>
                                <p>App</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-3.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="App 2"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-card">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-4.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Card 2</h4>
                                <p>Card</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-4.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="Card 2"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-web">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-5.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Web 2</h4>
                                <p>Web</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-5.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="Web 2"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-app">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-6.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>App 3</h4>
                                <p>App</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-6.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="App 3"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-card">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-7.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Card 1</h4>
                                <p>Card</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-7.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="Card 1"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-card">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-8.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Card 3</h4>
                                <p>Card</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-8.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="Card 3"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-web">
                        <div class="portfolio-wrap">
                            <img src="{{ asset('assets/frontend/assets/img/portfolio/portfolio-9.jpg') }}"
                                class="img-fluid" alt="">
                            <div class="portfolio-info">
                                <h4>Web 3</h4>
                                <p>Web</p>
                                <div class="portfolio-links">
                                    <a href="{{ asset('assets/frontend/assets/img/portfolio/portfolio-9.jpg') }}"
                                        data-gallery="portfolioGallery" class="portfokio-lightbox" title="Web 3"><i
                                            class="bi bi-plus"></i></a>
                                    <a href="portfolio-details.html" title="More Details"><i class="bi bi-link"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </section> --}}
        <!-- End Portfolio Section -->

        <!-- ======= Testimonials Section ======= -->
<!--        <section id="testimonials" class="testimonials">

            <div class="container" data-aos="fade-up">

                <header class="section-header text-center">
                    <h2>Testimonials</h2>
                    <p>What they are saying about us</p>
                </header><br>

                <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="200">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    Proin iaculis purus consequat sem cure digni ssim donec porttitora entum suscipit
                                    rhoncus. Accusantium quam, ultricies eget id, aliquam eget nibh et. Maecen aliquam,
                                    risus at semper.
                                </p>
                                <div class="profile mt-auto">
                                    <img src="{{ asset('assets/frontend/assets/img/testimonials/testimonials-1.jpg') }}"
                                        class="testimonial-img" alt="">
                                    <h3>Saul Goodman</h3>
                                    <h4>Ceo &amp; Founder</h4>
                                </div>
                            </div>
                        </div><!-- End testimonial item -->
 <!--                       <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    Export tempor illum tamen malis malis eram quae irure esse labore quem cillum quid
                                    cillum eram malis quorum velit fore eram velit sunt aliqua noster fugiat irure amet
                                    legam anim culpa.
                                </p>
                                <div class="profile mt-auto">
                                    <img src="{{ asset('assets/frontend/assets/img/testimonials/testimonials-2.jpg') }}"
                                        class="testimonial-img" alt="">
                                    <h3>Sara Wilsson</h3>
                                    <h4>Designer</h4>
                                </div>
                            </div>
                        </div><!-- End testimonial item -->

 <!--                       <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    Enim nisi quem export duis labore cillum quae magna enim sint quorum nulla quem veniam
                                    duis minim tempor labore quem eram duis noster aute amet eram fore quis sint minim.
                                </p>
                                <div class="profile mt-auto">
                                    <img src="{{ asset('assets/frontend/assets/img/testimonials/testimonials-3.jpg') }}"
                                        class="testimonial-img" alt="">
                                    <h3>Jena Karlis</h3>
                                    <h4>Store Owner</h4>
                                </div>
                            </div>
                        </div><!-- End testimonial item -->

 <!--                       <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    Fugiat enim eram quae cillum dolore dolor amet nulla culpa multos export minim fugiat
                                    minim velit minim dolor enim duis veniam ipsum anim magna sunt elit fore quem dolore
                                    labore illum veniam.
                                </p>
                                <div class="profile mt-auto">
                                    <img src="{{ asset('assets/frontend/assets/img/testimonials/testimonials-4.jpg') }}"
                                        class="testimonial-img" alt="">
                                    <h3>Matt Brandon</h3>
                                    <h4>Freelancer</h4>
                                </div>
                            </div>
                        </div><!-- End testimonial item -->

  <!--                      <div class="swiper-slide">
                            <div class="testimonial-item">
                                <div class="stars">
                                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                        class="bi bi-star-fill"></i>
                                </div>
                                <p>
                                    Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster
                                    veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam
                                    culpa fore nisi cillum quid.
                                </p>
                                <div class="profile mt-auto">
                                    <img src="{{ asset('assets/frontend/assets/img/testimonials/testimonials-5.jpg') }}"
                                        class="testimonial-img" alt="">
                                    <h3>John Larson</h3>
                                    <h4>Entrepreneur</h4>
                                </div>
                            </div>
                        </div><!-- End testimonial item -->

 <!--                   </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>

        </section>
        <!-- End Testimonials Section -->

        <!-- ======= Team Section ======= -->
        {{-- <section id="team" class="team">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Team</h2>
                    <p>Our hard working team</p>
                </header>

                <div class="row gy-4">

                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
                        <div class="member">
                            <div class="member-img">
                                <img src="{{ asset('assets/frontend/assets/img/team/team-1.jpg') }}" class="img-fluid"
                                    alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Walter White</h4>
                                <span>Chief Executive Officer</span>
                                <p>Velit aut quia fugit et et. Dolorum ea voluptate vel tempore tenetur ipsa quae aut. Ipsum
                                    exercitationem iure minima enim corporis et voluptate.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="200">
                        <div class="member">
                            <div class="member-img">
                                <img src="{{ asset('assets/frontend/assets/img/team/team-2.jpg') }}" class="img-fluid"
                                    alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Sarah Jhonson</h4>
                                <span>Product Manager</span>
                                <p>Quo esse repellendus quia id. Est eum et accusantium pariatur fugit nihil minima suscipit
                                    corporis. Voluptate sed quas reiciendis animi neque sapiente.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="300">
                        <div class="member">
                            <div class="member-img">
                                <img src="{{ asset('assets/frontend/assets/img/team/team-3.jpg') }}" class="img-fluid"
                                    alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>William Anderson</h4>
                                <span>CTO</span>
                                <p>Vero omnis enim consequatur. Voluptas consectetur unde qui molestiae deserunt. Voluptates
                                    enim aut architecto porro aspernatur molestiae modi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="400">
                        <div class="member">
                            <div class="member-img">
                                <img src="{{ asset('assets/frontend/assets/img/team/team-4.jpg') }}" class="img-fluid"
                                    alt="">
                                <div class="social">
                                    <a href=""><i class="bi bi-twitter"></i></a>
                                    <a href=""><i class="bi bi-facebook"></i></a>
                                    <a href=""><i class="bi bi-instagram"></i></a>
                                    <a href=""><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info">
                                <h4>Amanda Jepson</h4>
                                <span>Accountant</span>
                                <p>Rerum voluptate non adipisci animi distinctio et deserunt amet voluptas. Quia aut aliquid
                                    doloremque ut possimus ipsum officia.</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </section> --}}
        <!-- End Team Section -->

        <!-- ======= Clients Section ======= -->
        {{-- <section id="clients" class="clients">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Our Clients</h2>
                    <p>Temporibus omnis officia</p>
                </header>

                <div class="clients-slider swiper">
                    <div class="swiper-wrapper align-items-center">
                        <div class="swiper-slide"><img
                                src="{{ asset('assets/frontend/assets/img/clients/client-1.png') }}" class="img-fluid"
                                alt=""></div>
                        <div class="swiper-slide"><img
                                src="{{ asset('assets/frontend/assets/img/clients/client-2.png') }}" class="img-fluid"
                                alt=""></div>
                        <div class="swiper-slide"><img
                                src="{{ asset('assets/frontend/assets/img/clients/client-3.png') }}" class="img-fluid"
                                alt=""></div>
                        <div class="swiper-slide"><img
                                src="{{ asset('assets/frontend/assets/img/clients/client-4.png') }}" class="img-fluid"
                                alt=""></div>
                        <div class="swiper-slide"><img
                                src="{{ asset('assets/frontend/assets/img/clients/client-5.png') }}" class="img-fluid"
                                alt=""></div>
                        <div class="swiper-slide"><img
                                src="{{ asset('assets/frontend/assets/img/clients/client-6.png') }}" class="img-fluid"
                                alt=""></div>
                        <div class="swiper-slide"><img
                                src="{{ asset('assets/frontend/assets/img/clients/client-7.png') }}" class="img-fluid"
                                alt=""></div>
                        <div class="swiper-slide"><img
                                src="{{ asset('assets/frontend/assets/img/clients/client-8.png') }}" class="img-fluid"
                                alt=""></div>
                    </div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

        </section> --}}
        <!-- End Clients Section -->

        <!-- ======= Recent Blog Posts Section ======= -->

        <!-- ======= Contact Section ======= -->
        {{-- <section id="contact" class="contact">

            <div class="container" data-aos="fade-up">

                <header class="section-header">
                    <h2>Kontak</h2>
                    <p>Hubungi Kami</p>
                </header>

                <div class="row gy-4">

                    <div class="col-lg-6">

                        <div class="row gy-4">
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="bi bi-geo-alt"></i>
                                    <h3>Address</h3>
                                    <p>Bahagia Permai Raya<br>Buah Batu</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="bi bi-telephone"></i>
                                    <h3>Telepone</h3>
                                    <p>+62 **** **** **<br>+62 **** **** **</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="bi bi-envelope"></i>
                                    <h3>Email Us</h3>
                                    <p>Belajar.Link@gmail.com<br></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-box">
                                    <i class="bi bi-clock"></i>
                                    <!-- <h3>Open Hours</h3>
                                                              <p>Monday - Friday<br>9:00AM - 05:00PM</p> -->
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-6">
                        <form action="forms/contact.php" method="post" class="php-email-form">
                            <div class="row gy-4">

                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name"
                                        required>
                                </div>

                                <div class="col-md-6 ">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email"
                                        required>
                                </div>

                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="subject" placeholder="Subject"
                                        required>
                                </div>

                                <div class="col-md-12">
                                    <textarea class="form-control" name="message" rows="6" placeholder="Message" required></textarea>
                                </div>

                                <div class="col-md-12 text-center">
                                    <div class="loading">Loading</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">Your message has been sent. Thank you!</div>

                                    <button type="submit">Send Message</button>
                                </div>

                            </div>
                        </form>

                    </div>

                </div>

            </div>

        </section> --}}
        <!-- End Contact Section -->

    </main><!-- End #main -->
@endsection
