<?php 
include 'config.php';

// Logika Percabangan untuk menambah buku
if(isset($_POST['simpan'])) {
    $judul = bersihkan($_POST['judul']);
    $penulis = bersihkan($_POST['penulis']);
    $penerbit = bersihkan($_POST['penerbit']);
    $tahun = bersihkan($_POST['tahun']);
    $kategori = bersihkan($_POST['kategori']);
    $stok = bersihkan($_POST['stok']);
    
    // Percabangan validasi
    if(empty($judul) || empty($penulis)) {
        $error = "Judul dan penulis harus diisi!";
    } else {
        $query = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, kategori, jumlah_stok) 
                  VALUES ('$judul', '$penulis', '$penerbit', '$tahun', '$kategori', '$stok')";
        if(mysqli_query($koneksi, $query)) {
            $success = "Data buku berhasil ditambahkan!";
        } else {
            $error = "Gagal menambah data!";
        }
    }
}

// Hapus buku
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku='$id'");
    header("Location: buku.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Perpustakaan Digital</title>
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
                    <li class="nav-item"><a class="nav-link active" href="buku.php">Data Buku</a></li>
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
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span><i class="fas fa-book me-2"></i>Data Buku Perpustakaan</span>
                        <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                            <i class="fas fa-plus me-1"></i>Tambah Buku
                        </button>
                    </div>
                    <div class="card-body">
                        <?php if(isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        <?php if(isset($success)): ?>
                            <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php endif; ?>

                        <!-- Search -->
                        <form method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" name="cari" class="form-control" placeholder="Cari buku...">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Penulis</th>
                                        <th>Penerbit</th>
                                        <th>Tahun</th>
                                        <th>Kategori</th>
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Logika pencarian dengan percabangan
                                    if(isset($_GET['cari'])) {
                                        $cari = bersihkan($_GET['cari']);
                                        $query = "SELECT * FROM buku WHERE judul LIKE '%$cari%' OR penulis LIKE '%$cari%'";
                                    } else {
                                        $query = "SELECT * FROM buku ORDER BY id_buku DESC";
                                    }
                                    
                                    $result = mysqli_query($koneksi, $query);
                                    $no = 1;
                                    
                                    // Looping untuk menampilkan data
                                    while($row = mysqli_fetch_assoc($result)): 
                                        // Percabangan untuk status stok
                                        if($row['jumlah_stok'] > 0) {
                                            $status = '<span class="badge bg-success">Tersedia</span>';
                                        } else {
                                            $status = '<span class="badge bg-danger">Habis</span>';
                                        }
                                    ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $row['judul']; ?></td>
                                        <td><?php echo $row['penulis']; ?></td>
                                        <td><?php echo $row['penerbit']; ?></td>
                                        <td><?php echo $row['tahun_terbit']; ?></td>
                                        <td><?php echo $row['kategori']; ?></td>
                                        <td><?php echo $row['jumlah_stok'] . ' ' . $status; ?></td>
                                        <td>
                                            <a href="edit_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="buku.php?hapus=<?php echo $row['id_buku']; ?>" class="btn btn-danger btn-sm" 
                                               onclick="return confirm('Yakin ingin menghapus?')">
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
            </div>
        </div>
    </div>

    <!-- Modal Tambah Buku -->
    <div class="modal fade" id="tambahModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Buku Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Judul Buku</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Penulis</label>
                            <input type="text" name="penulis" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Penerbit</label>
                            <input type="text" name="penerbit" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Tahun Terbit</label>
                            <input type="number" name="tahun" class="form-control" max="2026">
                        </div>
                        <div class="mb-3">
                            <label>Kategori</label>
                            <select name="kategori" class="form-control">
                                <option value="Teknologi">Teknologi</option>
                                <option value="Pendidikan">Pendidikan</option>
                                <option value="Bahasa">Bahasa</option>
                                <option value="Sains">Sains</option>
                                <option value="Sosial">Sosial</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" min="0">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>