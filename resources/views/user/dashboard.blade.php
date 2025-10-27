<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">My Dashboard</a>
            <div class="d-flex">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5 text-center">
        <div class="card shadow p-4 mx-auto" style="max-width: 500px;">
            <h3 class="mb-3">Selamat Datang, {{ Auth::user()->name }} 👋</h3>
            <p class="text-muted">Kamu berhasil login ke sistem Laravel sederhana.</p>

            <div class="mt-4">
                <a href="#" class="btn btn-outline-primary">Lihat Profil</a>
                <a href="#" class="btn btn-outline-secondary">Pengaturan</a>
            </div>
        </div>
    </div>

</body>
</html>
