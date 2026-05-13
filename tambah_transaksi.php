<?php
include 'kelas.php';
include 'auth.php';
$db = new database();

$jadwals   = $db->tampil_jadwal();
$pelanggans = $db->tampil_pelanggan();

$pesan = "";

if (isset($_POST['tambah'])) {
    $id_transaksi  = $_POST['id_transaksi'];
    $id_jadwal     = $_POST['id_jadwal'];
    $id_pelanggan  = $_POST['id_pelanggan'];
    $tgl_transaksi = $_POST['tgl_transaksi'];
    $jumlah_tiket  = $_POST['jumlah_tiket'];
    $total_bayar   = $_POST['total_bayar'];
    $metode_bayar  = $_POST['metode_bayar'];

    $hasil = $db->tambah_transaksi($id_transaksi, $id_jadwal, $id_pelanggan, $tgl_transaksi, $jumlah_tiket, $total_bayar, $metode_bayar);
    if ($hasil) {
        $pesan = "<p style='color:green;'>Transaksi berhasil ditambahkan!</p>";
    }

    
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Transaksi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e;
            color: white;
            padding: 40px;
        }
        h2 { color: #e94560; margin-bottom: 20px; }
        .form-grid {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 12px;
            align-items: center;
            max-width: 450px;
        }
        .form-grid label { color: #e94560; font-weight: bold; }
        .form-grid input,
        .form-grid select {
            padding: 8px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #0f3460;
            color: white;
            width: 100%;
        }
        .btn-save {
            grid-column: span 2;
            margin-top: 5px;
        }
        .btn-save button {
            width: 100%;
            padding: 10px;
            background-color: #e94560;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
        }
        .btn-save button:hover { background-color: #c0392b; }
        a { color: #aaa; text-decoration: none; display: inline-block; margin-top: 15px; }
        a:hover { color: #e94560; }
    </style>
</head>
<body>

<h2>Beli Tiket</h2>

<?= $pesan ?>

<form method="POST" action="">
    <div class="form-grid">

        <label>ID Transaksi</label>
        <input type="text" name="id_transaksi" placeholder="TXXXX" required>

        <!-- ID Jadwal -->
        <label>ID Jadwal</label>
        <select name="id_jadwal" id="id_jadwal" onchange="hitungTotal()">
            <option value="" data-harga="0">Pilih Jadwal</option>
            <?php foreach ($jadwals as $j) { ?>
                <option value="<?= $j['id_jadwal'] ?>" data-harga="<?=$j['harga_tiket']?>">
                    <?= $j['id_jadwal'] ?> | <?= $j['tanggal_tayang'] ?> <?= $j['jam_tayang'] ?>
                </option>
            <?php } ?>
        </select>

        <!-- ID Pelanggan -->
        <label>ID Pelanggan</label>
        <select name="id_pelanggan">
            <option value="">Nama Pelanggan</option>
            <?php foreach ($pelanggans as $p) { ?>
                <option value="<?= $p['id_pelanggan'] ?>">
                    <?= $p['id_pelanggan'] ?> | <?= $p['nama_pelanggan'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Tanggal Transaksi</label>
        <input type="date" name="tgl_transaksi" required>

        <label>Jumlah Tiket</label>
        <input type="number" name="jumlah_tiket" id="jumlah_tiket" min="1" value="1" onchange="hitungTotal()">

        <label>Harga Per Tiket (Rp)</label>
        <input type="number" name="harga_satuan" value="0" readonly>

        <label>Total Bayar (Rp)</label>
        <input type="number" name="total_bayar" id="total_bayar" readonly value="0">

        <label>Metode Bayar</label>
        <select name="metode_bayar">
            <option value="QRIS">QRIS</option>
            <option value="Cash">Cash</option>
            <option value="Transfer">Transfer</option>
            <option value="Debit">Debit</option>
        </select>

        <div class="btn-save">
            <button type="submit" name="tambah">Tambah</button>
        </div>
        <a href="index.php">← Kembali ke Menu</a>
    </div>
</form>
<script>
    function hitungTotal()
    {
        const pilihJadwal=document.getElementById('id_jadwal');
        const harga=parseFloat(pilihJadwal.options[pilihJadwal.selectedIndex].getAttribute('data-harga')) || 0;
        const jumlah=parseInt(document.getElementById('jumlah_tiket').value) || 0;
        const total=harga*jumlah;
        document.getElementById('harga_satuan').value=harga;
        document.getElementById('total_bayar').value=total;
    }
</script>
</body>
</html>