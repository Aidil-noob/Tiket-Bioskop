<?php
include 'kelas.php';
include 'auth.php';
$film = new database();
$data = $film->tampil_film();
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
<th>Judul</th>
<th>Genre</th>
<th>Durasi Menit</th>
<th>Rating Usia</th>
</tr>
</thead>
<tbody>
<?php
foreach ($data as $row) {
	?>
	<tr>
	<td><?= $row['id_film'] ?></td>
	<td><?= $row['judul_film'] ?></td>
	<td><?= $row['genre'] ?></td>
	<td><?= $row['durasi_menit'] ?></td>
	<td><?= $row['rating_usia'] ?></td>
	</tr>
	<?php } ?>
</tbody>
</table>
<a href="index.php">← Kembali ke Menu</a>
</body>
</html>