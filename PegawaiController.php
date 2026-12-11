<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;

class PegawaiController extends Controller
{
    public function index()
    {
        $employees = Pegawai::all();

        return view('home', ['employees' => $employees]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'posisi' => 'required',
            'gaji' => 'required|numeric|min:0',
        ]);

        Pegawai::create($request->only([
            'nama',
            'posisi',
            'gaji'
        ]));

        return redirect()->route('pegawai.index');
    }

    public function createView()
    {
        return view('create');
    }
}

