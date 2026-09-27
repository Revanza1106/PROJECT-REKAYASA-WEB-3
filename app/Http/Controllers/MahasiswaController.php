<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nama'   => 'Nicolas Aldi Pratama',
            'nim'    => '12345678',
            'prodi'  => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang Viktor',
            'email'  => 'nicolasaldi08@gmail.com',
            'status' => 'Aktif',
        ];

        return view('page.profile', compact('mahasiswa'));
    }
}