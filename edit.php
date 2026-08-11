<?php
session_start();
include 'config.php';

// Proteksi halaman
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM jurnal WHERE id='$id'");
$data  = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {

    $tanggal  = $_POST['tanggal'];
    $materi   = $_POST['materi'];
    $progres  = $_POST['progres'];
    $catatan  = $_POST['catatan'];

    // cek apakah upload gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp    = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "uploads/".$gambar);

        mysqli_query($conn, "
            UPDATE jurnal SET
            tanggal='$tanggal',
            materi='$materi',
            progres='$progres',
            catatan='$catatan',
            gambar='$gambar'
            WHERE id='$id'
        ");
    } else {
        mysqli_query($conn, "
            UPDATE jurnal SET
            tanggal='$tanggal',
            materi='$materi',
            progres='$progres',
            catatan='$catatan'
            WHERE id='$id'
        ");
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jurnal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3 class="mb-3">Edit Jurnal</h3>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control"
                   value="<?= htmlspecialchars($data['tanggal']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Materi</label>
            <input type="text" name="materi" class="form-control"
                   value="<?= htmlspecialchars($data['materi']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Progres</label>
            <input type="text" name="progres" class="form-control"
                   value="<?= htmlspecialchars($data['progres']); ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control" rows="4" required><?= htmlspecialchars($data['catatan']); ?></textarea>
        </div>

        <?php if (!empty($data['gambar'])) { ?>
            <div class="mb-3">
                <label class="form-label">Gambar Saat Ini</label><br>
                <img src="uploads/<?= $data['gambar']; ?>" width="150" class="img-thumbnail">
            </div>
        <?php } ?>

        <div class="mb-3">
            <label class="form-label">Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>

    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>