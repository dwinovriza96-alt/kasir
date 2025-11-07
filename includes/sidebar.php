<?php
include_once '../config/database.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Ambil data pengaturan
$query_pengaturan = mysqli_query($koneksi, "SELECT * FROM pengaturan WHERE id = 1");
$pengaturan = mysqli_fetch_assoc($query_pengaturan);

// Ambil data user yang login
$user_id = $_SESSION['user_id'];
$query_user = mysqli_query($koneksi, "SELECT * FROM pengguna WHERE id = '$user_id'");
$user = mysqli_fetch_assoc($query_user);
?>
<div class="sidebar">
    <div class="sidebar-header">
        <h3 class="sidebar-title"><?php echo $pengaturan['nama_aplikasi']; ?></h3>
        <p class="sidebar-subtitle">POS System</p>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav-list">
            <li class="nav-section">
                <span class="nav-section-title">Menu Utama</span>
            </li>
            <li class="nav-item">
                <a href="../pages/order.php" class="nav-link <?php echo ($current_page == 'order') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-shopping-cart"></i>
                    <span class="nav-text">Order Penjualan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../pages/transaksi.php" class="nav-link <?php echo ($current_page == 'transaksi') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-receipt"></i>
                    <span class="nav-text">Transaksi</span>
                </a>
            </li>

            <li class="nav-section">
                <span class="nav-section-title">Manajemen</span>
            </li>
            <li class="nav-item">
                <a href="../pages/produk.php" class="nav-link <?php echo ($current_page == 'produk') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-box"></i>
                    <span class="nav-text">Produk</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../pages/kategori.php" class="nav-link <?php echo ($current_page == 'kategori') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-tags"></i>
                    <span class="nav-text">Kategori</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../pages/satuan.php" class="nav-link <?php echo ($current_page == 'satuan') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-balance-scale"></i>
                    <span class="nav-text">Satuan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../pages/pelanggan.php" class="nav-link <?php echo ($current_page == 'pelanggan') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-users"></i>
                    <span class="nav-text">Pelanggan</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="../pages/pengguna.php" class="nav-link <?php echo ($current_page == 'pengguna') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-user-cog"></i>
                    <span class="nav-text">Pengguna</span>
                </a>
            </li>

            <li class="nav-section">
                <span class="nav-section-title">Laporan</span>
            </li>
            <li class="nav-item">
                <a href="../pages/pengaturan.php" class="nav-link <?php echo ($current_page == 'pengaturan') ? 'active' : ''; ?>">
                    <i class="nav-icon fas fa-cog"></i>
                    <span class="nav-text">Pengaturan</span>
                </a>
            </li>
        </ul>
    </nav>
</div>




