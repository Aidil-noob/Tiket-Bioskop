<?php
include 'kelas.php';
include 'auth.php';
$film=new database();

if (isset($_POST['id_film'])) // memeriksa apakah id_film ada atau tidak
{
	$id_film=$_POST['id_film'];
	$film->hapus_film($id_film);
} 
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
            margin-left: 20px;
        }

        a:hover {
            color: #e94560;
        }
	</style>
	</head>
<body>
<form method="POST" action="">
<label for="id_film">ID</label>
<input type="text" name="id_film" placeholder="FXXXX" required>
<button type="submit">Hapus</button>
</form>
<a href="index.php">← Kembali ke Menu</a>
</body>
</html>