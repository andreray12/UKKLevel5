<?php
include 'fungsi.php';

// Cek login
requireLogin();

// Handle Delete jika ada parameter delete_id
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $koneksi->query("DELETE FROM barang WHERE id = $id");
    header("Location: index.php");
    exit();
}

// Ambil semua data barang
$items = $koneksi->query("SELECT * FROM barang")->fetch_all(MYSQLI_ASSOC);

// Hitung statistik
                     
$total_barang = $koneksi->query("SELECT COUNT(*) as total FROM barang WHERE jumlah_tersedia")->fetch_assoc()['total'];
$total_tersedia = $koneksi->query("SELECT SUM(jumlah_tersedia + jumlah) as total FROM barang")->fetch_assoc()['total'];
$total_dipinjam = $koneksi->query("SELECT SUM(jumlah - jumlah_tersedia) as total FROM barang")->fetch_assoc()['total'];
$transaksi_bulan = $koneksi->query("SELECT COUNT(*) as total FROM transaksi WHERE MONTH(tanggal) = MONTH(CURRENT_DATE())")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang - Sistem Inventaris</title>
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --success: #4cc9f0;
            --danger: #f72585;
            --warning: #f8961e;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --bg-dark: #121212;
            --card-dark: #1e1e1e;
            --border-dark: #333;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--light);
            line-height: 1.6;
            min-height: 100vh;
        }

        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 1rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }

        .nav-links {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 20px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 0.9rem;
        }

        .nav-links a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .nav-links a.logout {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ff6b6b;
        }

        .main-content {
            padding: 2rem 0;
            min-height: calc(100vh - 80px);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        .card {
            background-color: var(--card-dark);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }

        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--card-dark);
            min-width: 600px;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-dark);
        }

        th {
            background-color: rgba(67, 97, 238, 0.1);
            font-weight: 600;
            color: var(--primary);
        }

        tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        .action-links {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .action-links a {
            color: var(--primary);
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
            font-size: 0.8rem;
            border: 1px solid transparent;
        }

        .action-links a:hover {
            background-color: rgba(67, 97, 238, 0.1);
            border-color: var(--primary);
        }

        .action-links a.danger {
            color: var(--danger);
        }

        .action-links a.danger:hover {
            background-color: rgba(247, 37, 133, 0.1);
            border-color: var(--danger);
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="navbar">
                <div class="logo">
                    <span>📦</span>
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
                <h1 class="page-title">Daftar Barang</h1>
                <a href="form_barang.php" class="btn">
                    <span>+</span>
                    <span>Tambah Barang</span>
                </a>
            </div>

            <!-- Stats Cards -->
            <div class="stats-container">
                <div class="stat-card">
                    <div class="stat-value"><?= $total_barang ?></div>
                    <div class="stat-label">Total Barang</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= $total_tersedia ?></div>
                    <div class="stat-label">Barang Tersedia</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= $total_dipinjam ?></div>
                    <div class="stat-label">Sedang Dipinjam</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?= $transaksi_bulan ?></div>
                    <div class="stat-label">Transaksi Bulan Ini</div>
                </div>
            </div>

            <div class="card">
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Stok</th>
                                <th>Tersedia</th>
                                <th>Lokasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($items) > 0): ?>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['nama']) ?></td>
                                        <td><?= htmlspecialchars($item['deskripsi']) ?></td>
                                        <td><?= $item['jumlah'] ?></td>
                                        <td><?= $item['jumlah_tersedia'] ?></td>
                                        <td><?= htmlspecialchars($item['lokasi']) ?></td>
                                        <td>
                                            <div class="action-links">
                                                <a href="form_barang.php?id=<?= $item['id'] ?>">Edit</a>
                                                <a href="peminjaman.php?action=pinjam&id=<?= $item['id'] ?>">Pinjam</a>
                                                <?php if ($item['jumlah_tersedia'] < $item['jumlah']): ?>
                                                    <a href="peminjaman.php?action=kembali&id=<?= $item['id'] ?>">Kembalikan</a>
                                                <?php endif; ?>
                                                <a href="index.php?delete_id=<?= $item['id'] ?>" class="danger" onclick="return confirm('Hapus barang ini?')">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 2rem;">
                                        Tidak ada data barang
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteLinks = document.querySelectorAll('a.danger');
            
            deleteLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!confirm('Apakah Anda yakin ingin menghapus barang ini?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>