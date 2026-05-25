<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-reader me-2"></i>Perpustakaan Digital
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php"><i class="fas fa-home me-1"></i> Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buku.php"><i class="fas fa-book me-1"></i> Data Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="anggota.php"><i class="fas fa-users me-1"></i> Anggota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="peminjaman.php"><i class="fas fa-exchange-alt me-1"></i> Peminjaman</a>
                    </li>
                </ul>
                <button id="btn-theme" class="btn btn-outline-light btn-sm ms-2">
                    <i class="fas fa-moon me-1"></i>Dark
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-12 text-center text-white mb-5">
                <h1 class="display-4 fw-bold"><i class="fas fa-book-reader me-3"></i>Selamat Datang di Perpustakaan Digital</h1>
                <p class="lead">Kelola data buku, anggota, dan peminjaman dengan mudah</p>
            </div>
        </div>

        <!-- Statistics -->
        <?php
        // Looping untuk menghitung statistik
        $total_buku = 0;
        $total_anggota = 0;
        $total_pinjam = 0;
        
        $query_buku = mysqli_query($koneksi, "SELECT * FROM buku");
        while($buku = mysqli_fetch_assoc($query_buku)) {
            $total_buku++; // Looping untuk menghitung
        }
        
        $query_anggota = mysqli_query($koneksi, "SELECT * FROM anggota");
        while($anggota = mysqli_fetch_assoc($query_anggota)) {
            $total_anggota++;
        }
        
        $query_pinjam = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE status='dipinjam'");
        while($pinjam = mysqli_fetch_assoc($query_pinjam)) {
            $total_pinjam++;
        }
        ?>

        <div class="row mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="fas fa-book fa-3x text-primary mb-3"></i>
                    <h3><?php echo $total_buku; ?></h3>
                    <p>Total Buku</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="fas fa-users fa-3x text-success mb-3"></i>
                    <h3><?php echo $total_anggota; ?></h3>
                    <p>Total Anggota</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <i class="fas fa-exchange-alt fa-3x text-warning mb-3"></i>
                    <h3><?php echo $total_pinjam; ?></h3>
                    <p>Sedang Dipinjam</p>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-book me-2"></i>Kelola Buku
                    </div>
                    <div class="card-body">
                        <p>Tambah, edit, dan hapus data buku perpustakaan</p>
                        <a href="buku.php" class="btn btn-primary">Kelola Buku</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-users me-2"></i>Data Anggota
                    </div>
                    <div class="card-body">
                        <p>Kelola data anggota perpustakaan</p>
                        <a href="anggota.php" class="btn btn-primary">Kelola Anggota</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-exchange-alt me-2"></i>Peminjaman
                    </div>
                    <div class="card-body">
                        <p>Catat peminjaman dan pengembalian buku</p>
                        <a href="peminjaman.php" class="btn btn-primary">Kelola Peminjaman</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Sistem Manajemen Perpustakaan Digital | Project Based Learning</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>
</html>