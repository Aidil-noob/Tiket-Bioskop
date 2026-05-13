<?php
include 'kelas.php';
include 'auth.php';
$transaksi = new database();
$data = $transaksi->tampil_transaksi();
?>

<html>
    <head>
    <link rel="stylesheet" href="style.css" type="text/css">
    <style>
		a {
            color: #aaa;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }

        a:hover {
            color: #e94560;
        }
	</style>
    </head>
<body>
<table>
<thead>
<tr>
<th>ID Transaksi</th>
<th>ID Jadwal</th>
<th>ID Pelanggan</th>
<th>Tanggal Transaksi</th>
<th>Jumlah Tiket</th>
<th>Total Bayar</th>
<th>Metode Bayar</th>
</tr>
</thead>
<tbody>
<?php
foreach ($data as $row) {
	?>
	<tr>
	<td><?= $row['id_transaksi'] ?></td>
    <td><?= $row['id_jadwal'] ?></td>
    <td><?= $row['id_pelanggan'] ?></td>
	<td><?= $row['tanggal_transaksi'] ?></td>
	<td><?= $row['jumlah_tiket'] ?></td>
    <td><?= $row['total_bayar'] ?></td>
    <td><?= $row['metode_bayar'] ?></td>
	</tr>
	<?php } ?>
</tbody>
</table>
<a href="index.php">← Kembali ke Menu</a>
</body>
</html>