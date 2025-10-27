<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Admin Panel</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                     {{ Auth::user()->name }} (Admin)
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Isi Halaman -->
    <div class="container mt-5">
        <div class="card shadow-lg p-4">
            <h3 class="text-center mb-3 text-danger fw-bold">Selamat Datang di Dashboard Admin</h3>
            <p class="text-center text-muted">Anda login sebagai <b>Administrator</b>.  
                Gunakan panel ini untuk mengelola sistem dan pengguna.</p>

            <div class="row text-center mt-4">
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Kelola Pengguna</h5>
                            <p class="card-text text-muted">Tambah, edit, atau hapus akun pengguna.</p>
                            <a href="#" class="btn btn-danger">Buka</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Lihat Laporan</h5>
                            <p class="card-text text-muted">Pantau aktivitas dan data pengguna.</p>
                            <a href="#" class="btn btn-danger">Buka</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Pengaturan Sistem</h5>
                            <p class="card-text text-muted">Sesuaikan konfigurasi aplikasi.</p>
                            <a href="#" class="btn btn-danger">Buka</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>
