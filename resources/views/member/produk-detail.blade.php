@extends('layouts.member')

@section('content')
    @php
        use Illuminate\Support\Carbon;
        use App\Models\Produk;
        use App\Models\Tb_setting;
        $setting = Tb_setting::find(1);
    @endphp
    {{-- <br><br><br>
    <div class="container mt-5">
        <header class="section-header">
            <p class="mt-4 text-uppercase">{{ $artikel->judul }}</p>
            <span>{{ $artikel->user->name }} |
                {{ Carbon::parse($artikel->created_at)->translatedFormat('D, d F Y') }}</span>
        </header>
        <div class="card border-0">
            {!! $artikel->teks !!}
        </div>
    </div> --}}
    <br> <br> <br>
    <section id="blog" class="blog">
        <div class="container" data-aos="fade-up">

            <div class="row mt-5">

                <div class="col-lg-6 entries">

                    <article class="entry entry-single">

                        <div class="">
                            <img src="{{ $produk->cover() }}" alt="" class="rounded   " style="width: 150px;">
                        </div>

                        <h2 class="entry-title mt-4">
                            <a href="">{{ $produk->nama }}</a>
                        </h2>

                        <div class="entry-content">
                            {!! $produk->deskripsi !!}
                        </div>

                        {{-- <a href="https://wa.me/{{$setting->call_us}}" target="_blank" class="btn btn-primary">Hubungi Sekarang</a> --}}
                    </article><!-- End blog entry -->
                </div><!-- End blog entries list -->

                <div class="col-sm">
<article class="entry entry-single" style="border-top: 5px solid #013480; border-radius: 10px;">

                        <h3 style="color: #013480;"><b>Daftar</b></h3>
                        <br>
                            <form action="/produk/{{$produk->slug}}/simpanPendaftar" method="POST" enctype="multipart/form-data">
                                @csrf
                            <div class="row mb-3">
                                <div class="col-sm-4">Nama Lengkap</div>
                                <div class="col-sm">
                                    <input type="text" class="form-control" name="nama" placeholder="Nama lengkap" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4">Asal Sekolah</div>
                                <div class="col-sm">
                                    <input type="text" class="form-control" name="asal_sekolah" placeholder="Asal sekolah" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4">No Whatsapp</div>
                                <div class="col-sm">
                                    <input type="text" class="form-control" name="no_wa" placeholder="08123xxxx" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4">Email</div>
                                <div class="col-sm">
                                    <input type="text" class="form-control" name="email" placeholder="email" required>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-sm-4"></div>
                                <div class="col-sm">
                                    <button type="submit" class="btn w-100" style="background: #13a413; color: white;">Daftar Sekarang</button>
                                </div>
                            </div>
                        </form>

                    </article>

                </div><!-- End blog sidebar -->

            </div>

        </div>

    </section>
@endsection
