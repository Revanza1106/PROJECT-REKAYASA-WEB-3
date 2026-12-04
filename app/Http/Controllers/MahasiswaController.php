<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nama'   => 'Muhammad Revanza Firdaus',
            'nim'    => '251011700402',
            'prodi'  => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang Viktor',
            'email'  => 'revanza.firdaus@gmail.com',
            'status' => 'Aktif',
        ];

        return view('page.profile', compact('mahasiswa'));
    }
}