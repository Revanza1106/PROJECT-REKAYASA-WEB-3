@extends('layouts.app')

@section('title', 'Profile - UNPAM')

@section('content')
<div class="container py-5 d-flex justify-content-center">
    <div class="card shadow-sm text-center p-4" style="max-width: 400px; width: 100%; border-radius: 12px;">
        <!-- Foto Profil -->
        <div class="mb-3 d-flex justify-content-center">
            <img src="{{ asset('images/profile.jpg') }}"  class="rounded-circle img-thumbnail" alt="Foto Profil" style="width: 120px; height: 120px; object-fit: cover;">
        </div>
        
        <!-- Judul -->
        <h5 class="fw-bold mb-3">Profile Mahasiswa</h5>
        <hr>

        <!-- Detail Data Mahasiswa -->
        <div class="text-start fs-6">
            <p class="mb-2"><strong>Nama:</strong> Nicolas Aldi Pratama</p>
            <p class="mb-2"><strong>NIM:</strong> 123456789</p>
            <p class="mb-2"><strong>Jurusan:</strong> Sistem Informasi</p>
            <p class="mb-0"><strong>Email:</strong> Universitas Pamulang</p>
        </div>
    </div>
</div>
@endsection