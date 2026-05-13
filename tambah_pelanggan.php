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
            <label for="id_pelanggan">ID</label>
            <input type="text" name="id_pelanggan" placeholder="PXXXX">
            <label for="nama_pelanggan">Nama</label>
            <input type="text" name="nama_pelanggan" placeholder="Nama">
            <label for="no_hp">Nomor HP</label>
			<input type="text" name="no_hp" placeholder="08XXXXXXXXXX">
            <label for="jenis_kelamin">Kelamin</label>
            <select name="jenis_kelamin">
                <option value="L" id="jenis_kelamin">Laki_Laki</option>
                <option value="P" id="jenis_kelamin">Perempuan</option>
            </select>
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
$pelanggan=new database();
$pelanggan->connectMySQL();
if(isset($_POST['SAVE']))
{
    $id_pelanggan=$_POST['id_pelanggan'];
	$nama_pelanggan=$_POST['nama_pelanggan'];
	$no_hp=$_POST['no_hp'];
    $jenis_kelamin=$_POST['jenis_kelamin'];
    $pelanggan->tambah_pelanggan($id_pelanggan,$nama_pelanggan,$no_hp,$jenis_kelamin);
}
?>