<?php
include 'kelas.php';
include 'auth.php';
$jadwal = new database();
$data = $jadwal->tampil_jadwal();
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
<th>Tanggal Tayang</th>
<th>Jam Tayang</th>
<th>Harga Tiket</th>
</tr>
</thead>
<tbody>
<?php
foreach ($data as $row) {
	?>
	<tr>
	<td><?= $row['tanggal_tayang'] ?></td>
	<td><?= $row['jam_tayang'] ?></td>
    <td><?= $row['harga_tiket'] ?></td>
	</tr>
	<?php } ?>
</tbody>
</table>
<a href="index.php">← Kembali ke Menu</a>
</body>
</html>