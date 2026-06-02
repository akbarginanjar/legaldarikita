<?php

namespace App\Http\Controllers;

use App\Models\Tb_pendaftar_kampus;
use Illuminate\Http\Request;

class TbPendaftarKampusController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $pendaftar_kampus = Tb_pendaftar_kampus::where('id_kampus', $id)->orderBy('created_at', 'desc')->get();
        return view('admin.pendaftar-kampus.index', compact('pendaftar_kampus'));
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
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tb_pendaftar_kampus  $tb_pendaftar_kampus
     * @return \Illuminate\Http\Response
     */
    public function show(Tb_pendaftar_kampus $tb_pendaftar_kampus)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tb_pendaftar_kampus  $tb_pendaftar_kampus
     * @return \Illuminate\Http\Response
     */
    public function edit(Tb_pendaftar_kampus $tb_pendaftar_kampus)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tb_pendaftar_kampus  $tb_pendaftar_kampus
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tb_pendaftar_kampus $tb_pendaftar_kampus)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tb_pendaftar_kampus  $tb_pendaftar_kampus
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tb_pendaftar_kampus $tb_pendaftar_kampus)
    {
        //
    }
}
