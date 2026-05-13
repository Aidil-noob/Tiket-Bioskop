<?php
require_once 'auth.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tiket Bioskop</title>
    <style>
        /* CSS sama seperti sebelumnya */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        h1 { font-size: 32px; margin-bottom: 5px; color: #e94560; }
        p.subtitle { color: #aaa; margin-bottom: 10px; font-size: 14px; }
        .info-role {
            background: #16213e;
            border: 1px solid #e94560;
            border-radius: 6px;
            padding: 6px 16px;
            font-size: 13px;
            margin-bottom: 30px;
            color: #aaa;
        }
        .info-role span { color: #e94560; font-weight: bold; }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(3, 180px);
            gap: 20px;
        }
        .menu-card {
            background-color: #16213e;
            border: 1px solid #e94560;
            border-radius: 10px;
            padding: 25px 15px;
            text-align: center;
            text-decoration: none;
            color: white;
            transition: 0.3s;
        }
        .menu-card:hover { background-color: #e94560; transform: scale(1.05); }
        .menu-card .icon { font-size: 32px; margin-bottom: 8px; }
        .menu-card .label { font-size: 13px; font-weight: bold; }
        .logout {
            margin-top: 30px;
            color: #aaa;
            font-size: 13px;
            text-decoration: none;
        }
        .logout:hover { color: #e94560; }
    </style>
</head>
<body>

<h1>Tiket Bioskop</h1>
<p class="subtitle">Sistem Manajemen Bioskop</p>
<div class="info-role">
    Login sebagai: <span><?= $_SESSION['username'] ?></span>
    (<?= $_SESSION['role'] ?>)
</div>

<div class="menu-grid">

    <?php if ($role === 'admin') { ?>
        <a href="tampil_film.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Film</div>
        </a>
        <a href="tambah_film.php" class="menu-card">
            <div class="icon"></div><div class="label">Tambah Film</div>
        </a>
        <a href="edit_film.php" class="menu-card">
            <div class="icon"></div><div class="label">Edit Daftar Film</div>
        </a>
        <a href="hapus_film.php" class="menu-card">
            <div class="icon"></div><div class="label">Hapus Film</div>
        </a>
        <a href="tampil_studio.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Studio</div>
        </a>
        <a href="tambah_studio.php" class="menu-card">
            <div class="icon"></div><div class="label">Tambah Studio</div>
        </a>
        <a href="tampil_jadwal.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Jadwal</div>
        </a>
        <a href="tambah_jadwal.php" class="menu-card">
            <div class="icon"></div><div class="label">Tambah Jadwal</div>
        </a>
        <a href="hapus_jadwal.php" class="menu-card">
            <div class="icon"></div><div class="label">Hapus Jadwal</div>
        </a>
        <a href="tampil_pelanggan.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Pelanggan</div>
        </a>
        <a href="tambah_pelanggan.php" class="menu-card">
            <div class="icon"></div><div class="label">Tambah Pelanggan</div>
        </a>
        <a href="tampil_transaksi.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Transaksi</div>
        </a>
        <a href="tambah_transaksi.php" class="menu-card">
            <div class="icon"></div><div class="label">Beli Tiket</div>
        </a>

    <?php } elseif ($role === 'operator') { ?>
        <a href="tampil_transaksi.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Transaksi</div>
        </a>
        <a href="tambah_transaksi.php" class="menu-card">
            <div class="icon"></div><div class="label">Pesan Tiket</div>
        </a>
        <a href="tampil_jadwal.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Jadwal</div>
        </a>
        <a href="tambah_jadwal.php" class="menu-card">
            <div class="icon"></div><div class="label">Tambah Jadwal</div>
        </a>
        <a href="hapus_jadwal.php" class="menu-card">
            <div class="icon"></div><div class="label">Hapus Jadwal</div>
        </a>
        <a href="tampil_film.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Film</div>
        </a>

    <?php } elseif ($role === 'user') { ?>
        <a href="tampil_film.php" class="menu-card">
            <div class="icon"></div><div class="label">Daftar Film</div>
        </a>
        <a href="tampil_jadwal.php" class="menu-card">
            <div class="icon"></div><div class="label">Jadwal Tayang</div>
        </a>
        <a href="tambah_transaksi.php" class="menu-card">
            <div class="icon"></div><div class="label">Pesan Tiket</div>
        </a>
    <?php } ?>

</div>

<a href="logout.php" class="logout">Logout</a>

</body>
</html>