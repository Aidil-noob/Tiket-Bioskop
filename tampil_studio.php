<?php
include 'kelas.php';
include 'auth.php';
$studio = new database();
$data = $studio->tampil_studio();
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
<th>Kapasitas</th>
</tr>
</thead>
<tbody>
<?php
foreach ($data as $row) {
	?>
	<tr>
	<td><?= $row['id_studio'] ?></td>
	<td><?= $row['nama_studio'] ?></td>
	<td><?= $row['kapasitas'] ?></td>
	</tr>
	<?php } ?>
</tbody>
</table>
<a href="index.php">← Kembali ke Menu</a>
</body>
</html>