<?php 
include 'config.php';

// Tambah peminjaman
if(isset($_POST['pinjam'])) {
    $id_buku = $_POST['id_buku'];
    $id_anggota = $_POST['id_anggota'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $tanggal_kembali = $_POST['tanggal_kembali'];
    
    // Percabangan: Hitung denda jika terlambat
    $tgl_kembali = new DateTime($tanggal_kembali);
    $tgl_sekarang = new DateTime();
    $diff = $tgl_sekarang->diff($tgl_kembali);
    
    if($tgl_sekarang > $tgl_kembali) {
        // Looping untuk menghitung denda per hari
        $hari_terlambat = $diff->days;
        $denda_per_hari = 1000;
        $total_denda = 0;
        
        for($i = 0; $i < $hari_terlambat; $i++) {
            $total_denda += $denda_per_hari; // Looping
        }
    } else {
        $total_denda = 0;
    }
    
    $query = "INSERT INTO peminjaman (id_buku, id_anggota, tanggal_pinjam, tanggal_kembali, denda) 
              VALUES ('$id_buku', '$id_anggota', '$tanggal_pinjam', '$tanggal_kembali', '$total_denda')";
    
    if(mysqli_query($koneksi, $query)) {
        // Update stok buku
        mysqli_query($koneksi, "UPDATE buku SET jumlah_stok = jumlah_stok - 1 WHERE id_buku='$id_buku'");
        $success = "Peminjaman berhasil dicatat!";
    }
}

// Kembalikan buku
if(isset($_GET['kembalikan'])) {
    $id = $_GET['kembalikan'];
    $query_buku = mysqli_query($koneksi, "SELECT id_buku FROM peminjaman WHERE id_peminjaman='$id'");
    $data = mysqli_fetch_assoc($query_buku);
    
    mysqli_query($koneksi, "UPDATE peminjaman SET status='dikembalikan' WHERE id_peminjaman='$id'");
    mysqli_query($koneksi, "UPDATE buku SET jumlah_stok = jumlah_stok + 1 WHERE id_buku='".$data['id_buku']."'");
    header("Location: peminjaman.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman - Perpustakaan Digital</title>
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
                    <li class="nav-item"><a class="nav-link active" href="peminjaman.php">Peminjaman</a></li>
                </ul>
                <button id="btn-theme" class="btn btn-outline-light btn-sm ms-2">
                    <i class="fas fa-moon me-1"></i>Dark
                </button>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <?php if(isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-plus-circle me-2"></i>Form Peminjaman
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label>Pilih Buku</label>
                                <select name="id_buku" class="form-control" required>
                                    <option value="">-- Pilih Buku --</option>
                                    <?php
                                    $buku = mysqli_query($koneksi, "SELECT * FROM buku WHERE jumlah_stok > 0");
                                    while($b = mysqli_fetch_assoc($buku)) {
                                        echo "<option value='".$b['id_buku']."'>".$b['judul']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Pilih Anggota</label>
                                <select name="id_anggota" class="form-control" required>
                                    <option value="">-- Pilih Anggota --</option>
                                    <?php
                                    $anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
                                    while($a = mysqli_fetch_assoc($anggota)) {
                                        echo "<option value='".$a['id_anggota']."'>".$a['nama']." (".$a['nim'].")</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Tanggal Kembali</label>
                                <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control" required>
                            </div>
                            <div id="preview_denda" class="mt-2 small"></div>
                            <button type="submit" name="pinjam" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1"></i>Simpan Peminjaman
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-list me-2"></i>Data Peminjaman
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Buku</th>
                                    <th>Anggota</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Tgl Kembali</th>
                                    <th>Denda</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($koneksi, "
                                    SELECT p.*, b.judul, a.nama 
                                    FROM peminjaman p 
                                    JOIN buku b ON p.id_buku = b.id_buku 
                                    JOIN anggota a ON p.id_anggota = a.id_anggota 
                                    ORDER BY p.id_peminjaman DESC
                                ");
                                $no = 1;
                                while($row = mysqli_fetch_assoc($query)): 
                                    // Percabangan untuk status
                                    if($row['status'] == 'dipinjam') {
                                        $badge = 'warning';
                                        $aksi = '<a href="peminjaman.php?kembalikan='.$row['id_peminjaman'].'" 
                                                    class="btn btn-success btn-sm" onclick="return confirm(\'Kembalikan buku?\')">
                                                    <i class="fas fa-check"></i> Kembalikan</a>';
                                    } else {
                                        $badge = 'success';
                                        $aksi = '<span class="text-muted">Selesai</span>';
                                    }
                                ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><?php echo $row['judul']; ?></td>
                                    <td><?php echo $row['nama']; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?></td>
                                    <td>Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></td>
                                    <td><span class="badge bg-<?php echo $badge; ?>"><?php echo $row['status']; ?></span></td>
                                    <td><?php echo $aksi; ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>