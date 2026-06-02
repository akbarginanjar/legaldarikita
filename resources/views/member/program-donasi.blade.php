@extends('layouts.member')
@section('content')
    @php
        use Illuminate\Support\Carbon;
        use App\Models\Tb_program_donasi;
        $programDonasi = Tb_program_donasi::orderBy('created_at', 'desc')->paginate(8);
    @endphp

    <div>
        <br>
        <div class="container mt-5">
            <section id="recent-blog-posts" class="recent-blog-posts">
                <h4><b>Program Donasi</b></h4><br>
                <div class="" data-aos="fade-up">
                    <div class="row">
                        @foreach ($programDonasi as $item)
                    <div class="col-sm-3">
                        <div class="card shadow-sm" style="border-radius: 15px;">
                            <div class="card-body">
                                <img src="{{$item->gambar()}}" class="" style="height: 200px; width: 100%; object-fit: cover; border-radius: 15px;" alt="">
                                <h5 class="mt-3"><b>{{$item->judul}}</b></h5>
                                <div>{!! Str::limit($item->deskripsi, 80) !!}</div>
                                <hr>
                                <a href="/program-donasi/{{$item->slug}}" class="btn w-100 mt-auto text-white"
                                style="margin-top: 50px; background: #013480;"><span>Donasi Sekarang</a>
                            </div>
                        </div>
                    </div>
                @endforeach
                    </div>
                </div>
                <br>
                <center>
                    {!! $programDonasi->links() !!}
                </center>
            </section>
        </div>
    </div>
@endsection
