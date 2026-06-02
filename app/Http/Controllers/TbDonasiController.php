<?php

namespace App\Http\Controllers;

use App\Models\Tb_donasi;
use Illuminate\Http\Request;

class TbDonasiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $donasi = Tb_donasi::where('id_program_donasi', $id)->orderBy('created_at', 'desc')->get();
        return view('admin.donasi.index', compact('donasi'));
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
     * @param  \App\Models\Tb_donasi  $tb_donasi
     * @return \Illuminate\Http\Response
     */
    public function show(Tb_donasi $tb_donasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tb_donasi  $tb_donasi
     * @return \Illuminate\Http\Response
     */
    public function edit(Tb_donasi $tb_donasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tb_donasi  $tb_donasi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tb_donasi $tb_donasi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tb_donasi  $tb_donasi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tb_donasi $tb_donasi)
    {
        //
    }
}
