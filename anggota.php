<?php 
include 'config.php';

// Tambah anggota
if(isset($_POST['simpan'])) {
    $nama = bersihkan($_POST['nama']);
    $npm = bersihkan($_POST['npm']);
    $jurusan = bersihkan($_POST['jurusan']);
    $email = bersihkan($_POST['email']);
    
    $query = "INSERT INTO anggota (nama, npm, jurusan, email) 
              VALUES ('$nama', '$npm', '$jurusan', '$email')";
    mysqli_query($koneksi, $query);
    header("Location: anggota.php");
}

// Hapus
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM anggota WHERE id_anggota='$id'");
    header("Location: anggota.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Perpustakaan Digital</title>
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
                    <li class="nav-item"><a class="nav-link active" href="anggota.php">Anggota</a></li>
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
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-users me-2"></i>Data Anggota Perpustakaan</span>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="fas fa-plus me-1"></i>Tambah Anggota
                </button>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NPM</th>
                            <th>Nama</th>
                            <th>Jurusan</th>
                            <th>Email</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id_anggota DESC");
                        $no = 1;
                        while($row = mysqli_fetch_assoc($query)): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['npm']; ?></td>
                            <td><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['jurusan']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['tanggal_daftar'])); ?></td>
                            <td>
                                <a href="anggota.php?hapus=<?php echo $row['id_anggota']; ?>" 
                                   class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Anggota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>NPM</label>
                        <input type="text" name="npm" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jurusan</label>
                        <select name="jurusan" class="form-control">
                            <option>Teknik Informatika</option>
                            <option>Sistem Informasi</option>
                            <option>Teknik Komputer</option>
                            <option>Teknik Elektro</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>