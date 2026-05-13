<HTML>
    <HEAD>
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
    </HEAD>
    <BODY>
        <form method="POST" action="">
            <div class="form-grid">
            <label for="id">ID</label>
            <input type="text" name="id" placeholder="FXXXX">
            <label for="judul">Judul</label>
            <input type="text" name="judul" placeholder="Judul Film">
            <label for="genre">Genre</label>
            <input type="text" name="genre" placeholder="Genre">
            <label for="durasi">Durasi</label>
            <input type="number" name="durasi" placeholder="Durasi Menit">
            <label for="rating">Rating Usia</label>
            <input type="text" name="rating" placeholder="Rating Usia">
            <div class="btn-save">
            <button type="submit" name="SAVE" value="SAVE">Tambah</button>
            </div>
            <a href="index.php">← Kembali ke Menu</a>
            </div>
        </form>
    </BODY>
</HTML>

<?php
include 'kelas.php';
include 'auth.php';
$db=new database();
$db->connectMySQL();
if(isset($_POST['SAVE']))
{
    $id=$_POST['id'];
    $judul_film=$_POST['judul'];
    $genre=$_POST['genre'];
    $durasi_menit=$_POST['durasi'];
    $rating_usia=$_POST['rating'];
    $db->tambah_film($id,$judul_film,$genre,$durasi_menit,$rating_usia);
}
?>