<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a href="#" class="navbar-brand">Unpam - Profile Mahasiswa</a>
        </div>
    </nav>

    <div class="container flex-grow-1">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm text-center">
                    <div class="card-header bg-white py-4">
                        <!-- Gambar Dummy Foto Profil -->
                        <img src="https://picsum.photos/200" alt="Foto Profil"
                            style="width: 120px; height: 120px; object-fit: cover;"
                            class="rounded-circle img-thumbnail shadow-sm mb-3">
                        <h5 class="card-title mb-0">Profile Mahasiswa</h5>
                    </div>
                    <div class="card-body text-start">
                        <p class="mb-2"><strong>Nama:</strong> {{ $mahasiswa['nama'] }}</p>
                        <p class="mb-2"><strong>NIM:</strong> {{ $mahasiswa['nim'] }}</p>
                        <p class="mb-2"><strong>Jurusan:</strong> {{ $mahasiswa['jurusan'] }}</p>
                        <p class="mb-0"><strong>Email:</strong> {{ $mahasiswa['email'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>