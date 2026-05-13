<?php
include 'kelas.php';
include 'auth.php';
$film=new database();

if (isset($_POST['id_jadwal'])) // memeriksa apakah id_film ada atau tidak
{
	$id_jadwal=$_POST['id_jadwal'];
	$film->hapus_jadwal($id_jadwal);
} 
$jadwals = $film->tampil_jadwal();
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
<label for="id_jadwal">ID</label>
<select name="id_jadwal">
    <option value="">Pilih Jadwal</option>
    <?php foreach($jadwals as $j){ ?>
        <option value="<?=$j['id_jadwal']?>">
            <?=$j['id_jadwal'] ?> | <?=$j['tanggal_tayang']?><?=$j['jam_tayang']?>
        </option>
    <?php } ?>
</select>
<button type="submit">Hapus</button>
</form>
<a href="index.php">← Kembali ke Menu</a>
</body>
</html>