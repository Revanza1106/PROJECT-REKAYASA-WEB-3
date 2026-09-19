<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //
    public function index()
    {
        $mahasiswa = [
            'nim' => '12345678',
            'nama'=> 'Nico',
            'jurusan' => 'SI',
            'kampus'=> 'unpam viktor',
            'email' => 'nicolasaldi08@gmail.com',
            'status'=> 'aktif',
        ];
        return view('mahasiswa',compact ('mahasiswa'));
    }
}
