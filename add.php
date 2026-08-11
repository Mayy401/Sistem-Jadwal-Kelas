<?php
session_start();
include 'config.php';

// Proteksi halaman
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['submit'])) {

    $tanggal = $_POST['tanggal'];
    $materi  = $_POST['materi'];
    $progres = $_POST['progres'];
    $catatan = $_POST['catatan'];

    // upload gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    if ($gambar != "") {
        // Pastikan folder 'uploads/' sudah dibuat di direktori website Anda
        move_uploaded_file($tmp, "uploads/".$gambar);
    }

    mysqli_query($conn, "
        INSERT INTO jurnal (tanggal, materi, progres, catatan, gambar)
        VALUES ('$tanggal','$materi','$progres','$catatan','$gambar')
    ");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Catatan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-4">
<h2 class="mb-4">Tambah Catatan Jurnal</h2>

<form method="POST" enctype="multipart/form-data">
<div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Materi</label>
    <input type="text" name="materi" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Progres</label>
    <input type="text" name="progres" class="form-control" required>
</div>
<div class="mb-3">
    <label class="form-label">Catatan</label>
    <textarea name="catatan" class="form-control" rows="4" required></textarea>
</div>
<div class="mb-3">
    <label class="form-label">Tambahkan gambar</label>
    <input type="file" name="gambar" class="form-control">
</div>

<button type="submit" name="submit" class="btn btn-primary">Simpan</button>
<a href="index.php" class="btn btn-secondary">Batal</a>

</form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>