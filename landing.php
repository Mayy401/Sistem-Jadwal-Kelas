<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Jurnal Kemajuan Belajar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Jurnal Belajar</a>
        <a href="login.php" class="btn btn-light">Login</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="mb-3">Selamat Datang 👋</h1>
            <p class="lead">
                Aplikasi <strong>Jurnal Kemajuan Belajar</strong> digunakan untuk mencatat
                materi, progres, dan catatan pembelajaran secara terstruktur dan rapi.
            </p>
            <a href="login.php" class="btn btn-primary btn-lg mt-3">
                Mulai Sekarang
            </a>
        </div>

        <div class="col-md-6 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                 width="300" class="img-fluid">
        </div>
    </div>
</div>

<footer class="bg-dark text-white text-center p-3 mt-5">
    © <?= date('Y'); ?> Jurnal Kemajuan Belajar
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>