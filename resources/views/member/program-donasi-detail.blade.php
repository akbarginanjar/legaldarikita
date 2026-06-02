@extends('layouts.member')

@section('content')
    @php
        use Illuminate\Support\Carbon;
        use App\Models\Tb_artikel;
    @endphp
    <br> <br> <br>
    <section id="blog" class="blog">
        <div class="container" data-aos="fade-up">

            <div class="row">

                <div class="col-lg-5 entries">

                    <article class="entry entry-single" style="border-radius: 10px;">

                        <div class="entry-img">
                            <img src="{{ $program_donasi->gambar() }}" alt="" class=""
                                style="width: 100%; object-fit: cover; border-top-left-radius: 10px; border-top-right-radius: 10px;">
                        </div>

                        <h2 class="entry-title">
                            <a href="">{{ $program_donasi->judul }}</a>
                        </h2>

                        <div class="entry-meta">
                            <ul>
                                <li class="d-flex align-items-center"><i class="bi bi-person"></i>{{ $program_donasi->user->name }}
                                </li>
                                <li class="d-flex align-items-center"><i class="bi bi-calendar"></i><time
                                        datetime="2020-01-01">{{ Carbon::parse($program_donasi->tgl_pembuatan)->translatedFormat('D, d F Y') }}</time></a>
                                </li>
                                <li class="d-flex align-items-center"><i
                                        class="bi bi-clock"></i><time>{{ $program_donasi->waktu_pembuatan }}</time></a>
                                </li>
                                <li class="d-flex align-items-center"><i class="bi bi-eye"></i><time>{{ $program_donasi->viewer }}
                                        Viewer</time></a>
                                </li>
                            </ul>
                        </div>
                        <div class="row">
                            <div class="col">
                                <h6><b>Share</b></h6>
                                <a href="https://api.whatsapp.com/send?text={{ $url }}" class="btn"
                                    style="background: rgb(13, 187, 13);" target="_blank">
                                    <i class="bi bi-whatsapp text-white" style="font-size: 18px;"></i>
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank"
                                    class="btn" style="background: rgb(83, 83, 175);">
                                    <i class="bi bi-facebook text-white" style="font-size: 18px;"></i>
                                </a>
                            </div>
                        </div>
                        <!-- Input untuk URL artikel -->
                        <input type="text" id="articleUrl" value="{{ $url }}" hidden>

                        <div class="entry-content mt-3">

                            {!! $program_donasi->deskripsi !!}
                        </div>

                    </article><!-- End blog entry -->
                </div><!-- End blog entries list -->
                <div class="col-sm entries">

                    <article class="entry entry-single" style="border-top: 5px solid #013480; border-radius: 10px;">

                        <h3 style="color: #013480;"><b>Donasi</b></h3>
                        <br>
                            <form action="/program-donasi/{{$program_donasi->slug}}/donasi" method="POST" enctype="multipart/form-data">
                                @csrf
                            <div class="row mb-3">
                                <div class="col-sm-4">Nama Lengkap</div>
                                <div class="col-sm">
                                    <input type="text" class="form-control" name="nama" placeholder="Nama lengkap" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4">No Whatsapp</div>
                                <div class="col-sm">
                                    <input type="text" class="form-control" name="no_wa" placeholder="08123xxxx" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4">Nominal</div>
                                <div class="col-sm">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Rp</span>
                                        </div>
                                        <input type="number" class="form-control" name="jumlah" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4">Titip Do'a</div>
                                <div class="col-sm">
                                    <textarea name="titip_doa" rows="3" class="form-control"></textarea>
                                </div>
                            </div>
                            {{-- <div class="row mb-3">
                                <div class="col-sm-4">Transfer Ke</div>
                                <div class="col-sm">
                                    <select name="transfer" required class="form-select">
                                        <option value="">- Pilih Transfer -</option>
                                        <option value="BCA Virtual Account">BCA Virtual Account</option>
                                        <option value="BRI Virtual Account">BRI Virtual Account</option>
                                        <option value="BNI Virtual Account">BNI Virtual Account</option>
                                        <option value="Mandiri Virtual Account">Mandiri Virtual Account</option>
                                        <option value="Gopay">Gopay</option>
                                    </select>
                                </div>
                            </div> --}}
                            <div class="row mb-3">
                                <div class="col-sm-4"></div>
                                <div class="col-sm">
                                    <button type="submit" class="btn w-100" style="background: #13a413; color: white;">Donasi Sekarang</button>
                                </div>
                            </div>
                        </form>

                    </article><!-- End blog entry -->
                </div><!-- End blog entries list -->
            </div>
    </section>

    <script type="text/javascript">
        function formatRupiah(el) {
  let number_string = el.value.replace(/[^,\d]/g, '').toString(),
      split = number_string.split(','),
      sisa = split[0].length % 3,
      rupiah = split[0].substr(0, sisa),
      ribuan = split[0].substr(sisa).match(/\d{3}/gi);

  if (ribuan) {
    let separator = sisa ? '.' : '';
    rupiah += separator + ribuan.join('.');
  }

  rupiah = split[1] !== undefined ? rupiah + ',' + split[1] : rupiah;
  el.value = rupiah;
}
        document.querySelector('.refresh-captcha').addEventListener('click', function() {
            var captchaImage = document.querySelector('.captcha-img');
            var captchaSrc = captchaImage.src.split('?')[0];
            captchaImage.src = captchaSrc + '?' + Math.random();
        });
    </script>
@endsection



{{-- CREATE TABLE tb_comments ( id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_artikel BIGINT UNSIGNED NOT NULL, name VARCHAR(255), email VARCHAR(255), teks TEXT, created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL, FOREIGN KEY (id_artikel) REFERENCES tb_artikels(id) ON DELETE CASCADE ); --}}
