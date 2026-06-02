<?php

namespace App\Http\Controllers;

use App\Models\Tb_testimoni;
use Illuminate\Http\Request;

class TbTestimoniController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $testimoni = Tb_testimoni::orderBy('created_at', 'desc')->get();
        return view('admin.testimoni.index', compact('testimoni'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $testimoni = new Tb_testimoni();
        $testimoni->nama = $request->nama;
        $testimoni->jabatan = $request->jabatan;
        $testimoni->kutipan = $request->kutipan;
        if ($request->hasFile('foto')) {
            $image = $request->foto;
            $name = rand(1000, 9999) . $image->getClientOriginalName();
            $image->move('images/testimoni/', $name);
            $testimoni->foto = $name;
        }
        $testimoni->save();
        session()->put('success', 'Data Berhasil ditambahkan');
        return redirect()->route('testimoni.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tb_testimoni  $tb_testimoni
     * @return \Illuminate\Http\Response
     */
    public function show(Tb_testimoni $tb_testimoni)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tb_testimoni  $tb_testimoni
     * @return \Illuminate\Http\Response
     */
    public function edit(Tb_testimoni $tb_testimoni)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tb_testimoni  $tb_testimoni
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tb_testimoni $tb_testimoni)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tb_testimoni  $tb_testimoni
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $testimoni = Tb_testimoni::findOrFail($id);
        if (!Tb_testimoni::destroy($id)) {
            return redirect()->back();
        } else {
            $testimoni->delete();
            session()->put('success', 'Data Berhasil Di Hapus');
            return redirect()->route('testimoni.index');
        }
    }
}
