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
            <label for="id_studio">ID</label>
            <input type="text" name="id_studio" placeholder="SXXXX">
            <label for="nama_studio">Nama Studio</label>
            <input type="text" name="nama_studio" placeholder="Nama Studio">
            <label for="kapasitas">Kapasitas</label>
            <input type="text" name="kapasitas" placeholder="kapasitas">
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
$studio=new database();
$studio->connectMySQL();
if(isset($_POST['SAVE']))
{
    $id=$_POST['id_studio'];
    $nama_studio=$_POST['nama_studio'];
    $kapasitas=$_POST['kapasitas'];
    $studio->tambah_studio($id,$nama_studio,$kapasitas);
}
?>