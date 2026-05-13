<?php
class database {
    var $host = 'localhost';
    var $user = 'root';
    var $pass = '';
    var $dbName = 'db_tiket_bioskop';
    var $koneksi;

    function __construct()
    {
        $this->koneksi=mysqli_connect($this->host,$this->user,$this->pass,$this->dbName);
        if (mysqli_connect_errno())
        {
            echo "koneksi gagal:".mysqli_connect_error();
        }
    }

    function connectMySQL()
	{
		$koneksi = mysqli_connect($this->host, $this->user, $this->pass, $this->dbName);
		
		if (!$koneksi)
		{
			die("Koneksi Gagal : ".mysqli_connect_error());
		}
	}

    function tambah_film($id_film,$judul_film,$genre,$durasi_menit,$rating_usia)
    {
        $query="INSERT INTO film (id_film, judul_film, genre, durasi_menit, rating_usia) VALUES ('$id_film','$judul_film','$genre','$durasi_menit','$rating_usia')";
        $hasil=mysqli_query($this->koneksi,$query);
        if($hasil) echo "data telah disimpan";
		else echo "data film gagal";
    }

    function tampil_film()
    {
        $query=mysqli_query($this->koneksi,"SELECT * FROM film");
        while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
    }
	
	function hapus_film($id_film)
	{
		$query=mysqli_query($this->koneksi, "DELETE FROM film WHERE id_film = '$id_film'");
		if($query) echo "berhasil dihapus";
		else echo "gagal";
	}
	
	function edit_film($id_film,$judul,$genre,$durasi_menit,$rating_usia)
	{
		$query=mysqli_query($this->koneksi, "UPDATE film SET id_film='$id_film',judul_film='$judul',genre='$genre',durasi_menit='$durasi_menit',rating_usia='$rating_usia' WHERE id_film = '$id_film'");
		if($query) echo "berhasil";
		else echo "gagal";
	}
	
	function tambah_studio($id,$nama_studio,$kapasitas)
    {
        $query="INSERT INTO studio (id_studio, nama_studio, kapasitas) VALUES ('$id','$nama_studio','$kapasitas')";
        $hasil=mysqli_query($this->koneksi,$query);
        if($hasil) echo "data telah disimpan";
		else echo "data buku gagal";
    }
	
	function tampil_studio()
    {
        $query=mysqli_query($this->koneksi,"SELECT * FROM studio");
        while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
    }
	
	function tambah_jadwal($id_jadwal,$id_film,$id_studio,$tanggal_tayang,$jam_tayang,$harga_tiket)
    {
        $query="INSERT INTO jadwal_tayang (id_jadwal, id_film, id_studio, tanggal_tayang, jam_tayang, harga_tiket) VALUES ('$id_jadwal','$id_film','$id_studio','$tanggal_tayang','$jam_tayang',$harga_tiket)";
        $hasil=mysqli_query($this->koneksi,$query);
        if($hasil) echo "data telah disimpan";
		else echo "data gagal";
    }

    function tampil_jadwal()
    {
        $query=mysqli_query($this->koneksi,"SELECT * FROM jadwal_tayang");
        while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
    }

    function hapus_jadwal($id_jadwal)
	{
		$query=mysqli_query($this->koneksi, "DELETE FROM jadwal_tayang WHERE id_jadwal = '$id_jadwal'");
		if($query) echo "berhasil dihapus";
		else echo "gagal";
	}
	

    function tambah_pelanggan($id_pelanggan,$nama_pelanggan,$no_hp,$jenis_kelamin)
    {
        $query="INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_hp, jenis_kelamin) VALUES ('$id_pelanggan','$nama_pelanggan','$no_hp','$jenis_kelamin')";
        $hasil=mysqli_query($this->koneksi,$query);
        if($hasil) echo "data telah disimpan";
		else echo "data gagal";
    }

    function tampil_pelanggan()
    {
        $query=mysqli_query($this->koneksi,"SELECT * FROM pelanggan");
        while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
    }

    function tambah_transaksi($id_transaksi,$id_jadwal,$id_pelanggan,$tanggal_transaksi,$jumlah_tiket,$total_bayar,$metode_bayar)
    {
        $query="INSERT INTO transaksi (id_transaksi, id_jadwal, id_pelanggan, tanggal_transaksi, jumlah_tiket, total_bayar, metode_bayar) VALUES ('$id_transaksi','$id_jadwal','$id_pelanggan','$tanggal_transaksi',$jumlah_tiket,$total_bayar,'$metode_bayar')";
        $hasil=mysqli_query($this->koneksi,$query);
        if($hasil) echo "data telah disimpan";
		else echo "data gagal";
    }

    function tampil_transaksi()
    {
        $query=mysqli_query($this->koneksi,"SELECT * FROM transaksi");
        while ($row = mysqli_fetch_array($query))
			$data[] = $row;
		return $data;
    }
}
?>