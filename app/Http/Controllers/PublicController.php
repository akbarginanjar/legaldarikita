<?php

namespace App\Http\Controllers;

use App\Models\Tb_artikel;
use App\Models\Tb_galeri;
use App\Models\Tb_kategori_artikel;
use App\Models\Tb_kategori_galeri;
use App\Models\Tb_konten;
use App\Models\Tb_menu;
use App\Models\Tb_slide;
use App\Models\Tb_comment;
use App\Models\Tb_submenu;
use App\Models\Tb_video;
use App\Models\Produk;
use App\Models\Tb_visitor;
use App\Models\Tb_subscribe;
use App\Models\Tb_ebook;
use App\Models\Tb_kategori_ebook;
use App\Models\Tb_program_donasi;
use App\Models\Tb_donasi;
use App\Models\Tb_pendaftar_kampus;
use App\Mail\MailComment;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function welcome()
    {
        $slide = Tb_slide::all();
        $visitor = Tb_visitor::create([
            'ip_address' => '-',
            'browser' => '-',
            'device' => '-',
            'platform' => '-',
        ]);
        $visitor->save();
        $visitors = Tb_visitor::count();
        return view('welcome', compact('slide', 'visitors'));
    }

    public function menu(Tb_menu $tb_menu)
    {
        $menu = Tb_menu::find($tb_menu->id);
        $slide = Tb_slide::all();
        $kategoriGaleri = Tb_kategori_galeri::all();
        return view('member.menu', compact('menu', 'slide', 'kategoriGaleri'));
    }

    public function submenu(Tb_submenu $tb_submenu)
    {
        $submenu = Tb_submenu::find($tb_submenu->id);
        $slide = Tb_slide::all();
        $kategoriGaleri = Tb_kategori_galeri::all();
        return view(
            'member.submenu',
            compact('submenu', 'slide', 'kategoriGaleri')
        );
    }

    public function galeri(Tb_kategori_galeri $tb_kategori_galeri)
    {
        $kategoriGaleri = Tb_kategori_galeri::find($tb_kategori_galeri->id);
        $galeri = Tb_galeri::where(
            'id_kategori_galeri',
            $tb_kategori_galeri->id
        )->get();
        return view('member.galeri', compact('kategoriGaleri', 'galeri'));
    }

    public function artikel(Tb_kategori_artikel $tb_kategori_artikel)
    {
        $kategoriArtikel = Tb_kategori_artikel::find($tb_kategori_artikel->id);
        $artikel = Tb_artikel::where(
            'id_kategori_artikel',
            $tb_kategori_artikel->id
        )->paginate(9);
        return view('member.artikel', compact('kategoriArtikel', 'artikel'));
    }
    public function kampus()
    {
        $kampus = Tb_produk::orderBy(
            'created_at',
            'desc'
        )->paginate(9);
        return view('member.kampus', compact('kampus'));
    }

    public function artikelDetail($tb_kategori_artikel, Tb_artikel $tb_artikel)
    {
        $artikel = Tb_artikel::find($tb_artikel->id);
        $url = url()->current();
        $artikel->increment('viewer');
        $artikels = Tb_artikel::inRandomOrder()
            ->paginate(5)
            ;
        $kategoriArtikel = Tb_kategori_artikel::all();
        $komentar = Tb_comment::where('id_artikel', $tb_artikel->id)->orderBy('created_at', 'desc')->get();
        return view(
            'member.artikel-detail',
            compact('artikel', 'artikels', 'kategoriArtikel', 'komentar', 'url')
        );
    }

    public function ebook(Tb_kategori_ebook $tb_kategori_ebook)
    {
        $kategoriEbook = Tb_kategori_ebook::find($tb_kategori_ebook->id);
        $ebook = Tb_ebook::where(
            'id_kategori_ebook',
            $tb_kategori_ebook->id
        )->paginate(9);
        return view('member.ebook', compact('kategoriEbook', 'ebook'));
    }

    public function ebookDetail($tb_kategori_ebook, Tb_ebook $tb_ebook)
    {
        $ebook = Tb_ebook::find($tb_ebook->id);
        $url = url()->current();
        $ebook->increment('viewer');
        $ebooks = Tb_ebook::inRandomOrder()
            ->paginate(5)
            ;
        $kategoriEbook = Tb_kategori_ebook::all();
        // $komentar = Tb_comment::where('id_artikel', $tb_artikel->id)->orderBy('created_at', 'desc')->get();
        return view(
            'member.ebook-detail',
            compact('ebook', 'ebooks', 'kategoriEbook', 'url')
        );
    }
    public function videoDetail(Tb_video $tb_video)
    {
        $video = Tb_video::find($tb_video->id);
        return view(
            'member.video-detail',
            compact('video')
        );
    }
    public function sendComment(Request $request)
    {
        // Tb_comment::create($request->except('_token'));

        $comment = new Tb_comment();
        $comment->id_artikel = $request->id_artikel;
        $comment->name = $request->name;
        $comment->email = $request->email;
        $comment->publish = 0;
        $comment->teks = $request->teks;
        $comment->save();

        // $details = [
        //     'title' => 'Komentar dari ' . $request->email,
        //     'body' => 'Pesan : ' . $request->teks
        // ];
        // Mail::to('akbarginanjar0@gmail.com')->send(new MailComment($details));
        
        session()->put('success', 'Komentar Anda Berhasil Terkirim, akan diproses Admin');
        return back();
    }
    
    public function produkDetail(Produk $produk)
    {
        $produk = Produk::find($produk->id);
        $produks = Produk::inRandomOrder()
            ->limit(8)
            ->get();
        return view('member.produk-detail', compact('produk', 'produks'));
    }

    public function subscribe(Request $request)
    {
        Tb_subscribe::create($request->except('_token'));
        session()->put('success', 'Anda Berhasil Berlangganan');
        return back();
    }
    
    public function programDonasiDetail(Tb_program_donasi $tb_program_donasi)
    {
        $url = url()->current();
        $program_donasi = Tb_program_donasi::find($tb_program_donasi->id);
        return view('member.program-donasi-detail', compact('program_donasi', 'url'));
    }
    public function programDonasiKirim(Request $request, Tb_program_donasi $tb_program_donasi)
    {
        $donasi = new Tb_donasi();
        $donasi->id_program_donasi = $tb_program_donasi->id;
        $donasi->nama = $request->nama;
        $donasi->no_wa = $request->no_wa;
        $donasi->titip_doa = $request->titip_doa;
        $donasi->jumlah = $request->jumlah;
        $kode = str_pad(random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
        $donasi->kode_donasi = $kode;
        $donasi->save();
        session()->put('success', 'Terimakasih, Anda berhasil melakukan Donasi');
        return redirect('/program-donasi/' . $tb_program_donasi->slug . '/' . $kode);
    }

    public function invoiceDonasi(Tb_program_donasi $tb_program_donasi, Tb_donasi $tb_donasi) 
    {
        return view('member.invoice-donasi', compact('tb_program_donasi', 'tb_donasi'));
    }

    public function simpanPendaftar(Request $request, Produk $produk)
    {
        $pendaftar = new Tb_pendaftar_kampus();
        $pendaftar->id_kampus = $produk->id;
        $pendaftar->asal_sekolah = $request->asal_sekolah;
        $pendaftar->nama_lengkap = $request->nama;
        $pendaftar->no_wa = $request->no_wa;
        $pendaftar->email = $request->email;
        $pendaftar->save();
        session()->put('success', 'Data anda sudah terkirim');
        return back();
    }
}