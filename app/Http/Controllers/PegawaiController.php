<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function index()
    {
        $data = Pegawai::all();
        return view('home', compact('data'));
    }

    public function createView()
    {
        return view('tambah');
    }
    public function create(Request $request)
    {
        Pegawai::create([
            'nama' => $request->nama,
            'posisi' => $request->posisi,
            'gaji' => $request->gaji,
        ]);
        return redirect('/')->with('success', 'Data berhasil ditambahkan');
    }
}

