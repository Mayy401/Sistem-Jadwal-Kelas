<?php
session_start();
include 'config.php';

// Proteksi halaman: jika belum login, kembalikan ke login.php
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// ambil data jurnal
$query = mysqli_query($conn, "SELECT * FROM jurnal ORDER BY id DESC");
$no = 1;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Jurnal Kemajuan Belajar</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h2 class="mb-4">📘 Jurnal Kemajuan Belajar</h2>

    <div class="mb-3">
        <a href="add.php" class="btn btn-success btn-sm">➕ Tambah Catatan</a>
        <a href="logout.php" class="btn btn-danger btn-sm">🚪 Logout</a>
    </div>

    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark text-center">
            <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Materi</th>
                <th>Progres</th>
                <th>Catatan</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($query) > 0) { ?>
            <?php while ($data = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td><?= $data['tanggal']; ?></td>
                <td><?= $data['materi']; ?></td>
                <td><?= $data['progres']; ?></td>
                <td><?= $data['catatan']; ?></td>
                <td class="text-center">
                    <?php if ($data['gambar'] != "") { ?>
                        <img src="uploads/<?= $data['gambar']; ?>" width="80">
                    <?php } else { ?>
                        -
                    <?php } ?>
                </td>
                <td class="text-center">
                    <a href="edit.php?id=<?= $data['id']; ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                    <a href="delete.php?id=<?= $data['id']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus data?')">
                       🗑️ Hapus
                    </a>
                </td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <td colspan="7" class="text-center">Data masih kosong</td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>