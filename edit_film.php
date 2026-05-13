<?php
include 'kelas.php';
include 'auth.php';
$film = new database();

if (isset($_POST['id_film'])) {
	$id_film = $_POST['id_film'];
	$judul = $_POST['judul'];
	$genre = $_POST['genre'];
	$durasi_menit = $_POST['durasi_menit'];
	$rating_usia = $_POST['rating_usia'];
	$film->edit_film($id_film, $judul, $genre, $durasi_menit, $rating_usia);
}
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
	<form method="POST" action="">
		<div class="form-grid">
			<label for="id_film">ID</label>
			<input type="text" name="id_film" placeholder="FXXXX">
			<label for="judul">judul</label>
			<input type="text" name="judul" placeholder="Judul">
			<label for="genre">genre</label>
			<input type="text" name="genre" placeholder="Genre">
			<label for="durasi_menit">durasi</label>
			<input type="text" name="durasi_menit" placeholder="Menit">
			<label for="rating_usia">rating usia</label>
			<input type="text" name="rating_usia" placeholder="Rating">
			<div class="btn-save">
				<button type="submit">Edit</button>
			</div>
			
		</div>
		<a href="index.php">← Kembali ke Menu</a>
	</form>
</body>

</html>