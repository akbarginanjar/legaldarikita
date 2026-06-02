@extends('layouts.member')

@section('content')
    @php
        use Illuminate\Support\Carbon;
    @endphp
    <br> <br> <br>
    <section id="blog" class="blog">
        <div class="container">
<center>
                <div class="col-lg-7 entries">
                    <br>
<img src="{{asset('images/logotext-pelitailmu.png')}}" style="width: 300px;" alt="">
                    <div class="card mt-5" style="border-radius: 10px;">
                        <div class="card-header text-white" style="background: #013480;">
                            <h4 class="mt-2"><b> Informasi Donasi </b></h4>
                        </div>
                        <div class="card-body text-start">
                            <div class="alert alert-primary">
                                Silahkan transfer ke nomor rekening sesuai dengan nominal
                            </div>
                            <div class="card">
                                <div class="card-body">
                                    <b>Nomor rekening</b>
                                    {!!$tb_program_donasi->rekening!!}
                                </div>
                            </div>
                            
                            <div style="font-size: 13px;" class="mt-2">Nominal</div>
                            <div style="font-size: 30px;"><b>{{ number_format($tb_donasi->jumlah, 0, ',', '.') }}</b></div>
                            <table class="table">
                                <tr>
                                    <td>Kode Donasi</td>
                                    <td>:</td>
                                    <td>{{$tb_donasi->kode_donasi}}</td>
                                </tr>
                                <tr>
                                    <td>Program</td>
                                    <td>:</td>
                                    <td>{{$tb_program_donasi->judul}}</td>
                                </tr>
                                <tr>
                                    <td>Donatur</td>
                                    <td>:</td>
                                    <td>{{$tb_donasi->nama}}</td>
                                </tr>
                                <tr>
                                    <td>Nominal</td>
                                    <td>:</td>
                                    <td>{{ number_format($tb_donasi->jumlah, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td>Waktu</td>
                                    <td>:</td>
                                    <td>{{ Carbon::parse($tb_donasi->created_at)->translatedFormat('d-m-Y') }}</td>
                                </tr>
                            </table>
                            <br>
                            <a href="/donasi" class=" btn btn-outline-primary w-100">Lihat Program Lainnya</a>
                        </div>
                    </div>
                </div>
</center>
            </div>
    </section>

@endsection