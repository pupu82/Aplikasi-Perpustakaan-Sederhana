<?php
include 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: buku.php');
    exit;
}

$id_buku = intval($_GET['id']);

// Ambil data buku yang akan diedit
$query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku = $id_buku");
$buku = mysqli_fetch_assoc($query);

if (!$buku) {
    header('Location: buku.php');
    exit;
}

if (isset($_POST['simpan'])) {
    $judul = bersihkan($_POST['judul']);
    $penulis = bersihkan($_POST['penulis']);
    $penerbit = bersihkan($_POST['penerbit']);
    $tahun = bersihkan($_POST['tahun']);
    $kategori = bersihkan($_POST['kategori']);
    $stok = bersihkan($_POST['stok']);

    $update = "UPDATE buku SET
        judul = '$judul',
        penulis = '$penulis',
        penerbit = '$penerbit',
        tahun_terbit = '$tahun',
        kategori = '$kategori',
        jumlah_stok = '$stok'
        WHERE id_buku = $id_buku";

    if (mysqli_query($koneksi, $update)) {
        $success = 'Data buku berhasil diupdate.';
        $query = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku = $id_buku");
        $buku = mysqli_fetch_assoc($query);
    } else {
        $error = 'Gagal memperbarui data buku.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-reader me-2"></i>Perpustakaan Digital
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="buku.php">Data Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="anggota.php">Anggota</a></li>
                    <li class="nav-item"><a class="nav-link" href="peminjaman.php">Peminjaman</a></li>
                </ul>
                <button id="btn-theme" class="btn btn-outline-light btn-sm ms-2">
                    <i class="fas fa-moon me-1"></i>Dark
                </button>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-edit me-2"></i>Edit Buku
            </div>
            <div class="card-body">
                <?php if (isset($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($buku['judul']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="<?php echo htmlspecialchars($buku['penulis']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="<?php echo htmlspecialchars($buku['penerbit']); ?>">
                    </div>
                    <div class="mb-3">
                        <label>Tahun Terbit</label>
                        <input type="number" name="tahun" class="form-control" value="<?php echo htmlspecialchars($buku['tahun_terbit']); ?>">
                    </div>
                    <div class="mb-3">
                        <label>Kategori</label>
                        <input type="text" name="kategori" class="form-control" value="<?php echo htmlspecialchars($buku['kategori']); ?>">
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?php echo htmlspecialchars($buku['jumlah_stok']); ?>" min="0">
                    </div>
                    <button type="submit" name="simpan" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Simpan Perubahan
                    </button>
                    <a href="buku.php" class="btn btn-secondary ms-2">Batal</a>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
