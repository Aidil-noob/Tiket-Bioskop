<?php
include 'kelas.php';
include 'auth.php';
$pelanggan = new database();
$data = $pelanggan->tampil_pelanggan();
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
<th>ID</th>
<th>Nama</th>
<th>No HP</th>
<th>Kelamin</th>
</tr>
</thead>
<tbody>
<?php
foreach ($data as $row) {
	?>
	<tr>
	<td><?= $row['id_pelanggan'] ?></td>
	<td><?= $row['nama_pelanggan'] ?></td>
	<td><?= $row['no_hp'] ?></td>
    <td><?= $row['jenis_kelamin'] ?></td>
	</tr>
	<?php } ?>
</tbody>
</table>
<a href="index.php">← Kembali ke Menu</a>
</body>
</html>