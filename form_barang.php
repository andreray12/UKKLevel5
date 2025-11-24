<?php
include 'fungsi.php';
 
requireLogin();

$id = $_GET['id'] ?? null;
$data = null;
 
if ($id) {
    $data = $koneksi->query("SELECT * FROM barang WHERE id = $id")->fetch_assoc();
}
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $jumlah = $_POST['jumlah'];
    $jumlah_tersedia = $_POST['jumlah_tersedia'];
    $lokasi = $_POST['lokasi'];
    $kode = $_POST['kode'];

    if ($id && $data) { 
        $stmt = $koneksi->prepare("UPDATE barang SET nama=?, deskripsi=?, jumlah=?, jumlah_tersedia=?, lokasi=?, kode=? WHERE id=?");
        $stmt->bind_param("ssiiisi", $nama, $deskripsi, $jumlah, $jumlah_tersedia, $lokasi, $kode, $id);
    } else { 
        $stmt = $koneksi->prepare("INSERT INTO barang (nama, deskripsi, jumlah, jumlah_tersedia, lokasi, kode) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiiis", $nama, $deskripsi, $jumlah, $jumlah_tersedia, $lokasi, $kode);
    }

    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? 'Edit' : 'Tambah' ?> Barang - Sistem Inventaris</title>
    <link rel="stylesheet" href="assets/p.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="navbar">
                <div class="logo">
                    <span class="logo-icon">📦</span>
                    <span>Sistem Inventaris</span>
                </div>
                <div class="nav-links">
                    <a href="index.php">
                        <span>📦</span>
                        <span>Barang</span>
                    </a>
                    <a href="transaksi.php">
                        <span>📝</span>
                        <span>Transaksi</span>
                    </a>
                    <?php if (isSuperAdmin()): ?>
                        <a href="users.php">
                            <span>👥</span>
                            <span>Users</span>
                        </a>
                    <?php endif; ?>
                    <a href="logout.php" class="logout">
                        <span>🚪</span>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <div class="main-content">
        <div class="container">
            <div class="page-header">
                <h1 class="page-title"><?= $id ? 'Edit' : 'Tambah' ?> Barang</h1>
                <a href="index.php" class="btn">Kembali</a>
            </div>

            <div class="card">
                <div class="form-container">
                    <form method="post">
                        <div class="form-group">
                            <label>Nama Barang</label>
                            <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?? '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" required><?= $data['deskripsi'] ?? '' ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Total</label>
                            <input type="number" name="jumlah" class="form-control" value="<?= $data['jumlah'] ?? '' ?>" required min="0">
                        </div>

                        <div class="form-group">
                            <label>Jumlah Tersedia</label>
                            <input type="number" name="jumlah_tersedia" class="form-control" value="<?= $data['jumlah_tersedia'] ?? '' ?>" required min="0">
                        </div>

                        <div class="form-group">
                            <label>Lokasi</label>
                            <input type="text" name="lokasi" class="form-control" value="<?= $data['lokasi'] ?? '' ?>" required>
                        </div>

                        <div class="form-group">
                            <label>Kode Barang</label>
                            <input type="text" name="kode" class="form-control" value="<?= $data['kode'] ?? '' ?>" required>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn">Simpan</button>
                            <a href="index.php" class="btn btn-danger">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>