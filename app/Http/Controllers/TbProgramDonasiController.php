<?php

namespace App\Http\Controllers;

use App\Models\Tb_program_donasi;
use Illuminate\Http\Request;
use Validator;
use Auth;
use Str;

class TbProgramDonasiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $program_donasi = Tb_program_donasi::orderBy('created_at', 'desc')->get();
        return view('admin.program-donasi.index', compact('program_donasi'));
    }
    
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.program-donasi.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'judul' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|max:2048',
        ];

        $message = [
            'required' => 'Data wajib diisi!',
            'unique' => 'Data sudah ada!',
            'min' => 'Teks minimal :min karakter'
        ];

        $validation = Validator::make($request->all(), $rules, $message);
        if ($validation->fails()) {
            session()->put('danger', 'Data yang anda input tidak valid, silahkan di ulang');
            return back()->withErrors($validation)->withInput();
        }
        $program_donasi = new Tb_program_donasi();
        $program_donasi->id_user = Auth::user()->id;
        $program_donasi->judul = $request->judul;
        $program_donasi->tgl_pembuatan = $request->tgl_pembuatan;
        $program_donasi->waktu_pembuatan = $request->waktu_pembuatan;
        $program_donasi->slug = Str::slug($request->judul);
        $program_donasi->deskripsi = $request->deskripsi;
        $program_donasi->rekening = $request->rekening;
        $program_donasi->viewer = 0;
        if ($request->hasFile('gambar')) {
            $image = $request->gambar;
            $name = rand(1000, 9999) . $image->getClientOriginalName();
            $image->move('images/program-donasi/', $name);
            $program_donasi->gambar = $name;
        }
        $program_donasi->save();
        session()->put('success', 'Data Berhasil ditambahkan');
        return redirect()->route('program-donasi.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tb_program_donasi  $tb_program_donasi
     * @return \Illuminate\Http\Response
     */
    public function show(Tb_program_donasi $tb_program_donasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tb_program_donasi  $tb_program_donasi
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $program_donasi = Tb_program_donasi::findOrFail($id);
        return view('admin.program-donasi.edit', compact('program_donasi'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tb_program_donasi  $tb_program_donasi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $rules = [
            'judul' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|max:2048',
        ];

        $message = [
            'required' => 'Data wajib diisi!',
            'unique' => 'Data sudah ada!',
            'min' => 'Teks minimal :min karakter'
        ];

        $validation = Validator::make($request->all(), $rules, $message);
        if ($validation->fails()) {
            session()->put('danger', 'Data yang anda input tidak valid, silahkan di ulang');
            return back()->withErrors($validation)->withInput();
        }
        $program_donasi = Tb_program_donasi::findOrFail($id);
        $program_donasi->id_user = Auth::user()->id;
        $program_donasi->judul = $request->judul;
        $program_donasi->tgl_pembuatan = $request->tgl_pembuatan;
        $program_donasi->waktu_pembuatan = $request->waktu_pembuatan;
        $program_donasi->slug = Str::slug($request->judul);
        $program_donasi->deskripsi = $request->deskripsi;
        $program_donasi->rekening = $request->rekening;
        $program_donasi->viewer = 0;
        if ($request->hasFile('gambar')) {
            $image = $request->gambar;
            $name = rand(1000, 9999) . $image->getClientOriginalName();
            $image->move('images/program-donasi/', $name);
            $program_donasi->gambar = $name;
        }
        $program_donasi->save();
        session()->put('success', 'Data Berhasil ditambahkan');
        return redirect()->route('program-donasi.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tb_program_donasi  $tb_program_donasi
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $program_donasi = Tb_program_donasi::findOrFail($id);
        if (!Tb_program_donasi::destroy($id)) {
            return redirect()->back();
        } else {
            $program_donasi->deleteGambar();
            $program_donasi->delete();
            session()->put('success', 'Data Berhasil Di Hapus');
            return redirect()->route('program-donasi.index');
        }
    }
}
