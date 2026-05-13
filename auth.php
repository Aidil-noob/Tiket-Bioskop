<?php
session_start();

// Jika belum login, redirect ke login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

// Fungsi cek akses halaman
function cekAkses($halaman) {
    global $role;

    $akses = [
        'admin' => [
            'tampil_film', 'tambah_film', 'edit_film', 'hapus_film',
            'tampil_studio', 'tambah_studio',
            'tampil_jadwal', 'tambah_jadwal',
            'tampil_pelanggan', 'tambah_pelanggan',
            'tampil_transaksi', 'tambah_transaksi'
        ],
        'operator' => [
            'tambah_transaksi', 'tampil_transaksi'
        ],
        'user' => [
            'tampil_film', 'tampil_jadwal', 'tambah_transaksi'
        ],
    ];

    if (!in_array($halaman, $akses[$role])) {
        die("
            <div style='text-align:center; margin-top:100px; font-family:Arial;'>
                <h2 style='color:red;'>⛔ Akses Ditolak!</h2>
                <p>Kamu tidak punya izin untuk mengakses halaman ini.</p>
                <a href='index.php'>← Kembali</a>
            </div>
        ");
    }
}
?>