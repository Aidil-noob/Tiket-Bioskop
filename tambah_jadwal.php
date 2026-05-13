<?php
require_once 'kelas.php';
include 'auth.php';
$db = new database();

$films  = $db->tampil_film();
$studios = $db->tampil_studio();

$pesan = "";

if (isset($_POST['tambah'])) {
    $id_jadwal      = $_POST['id_jadwal'];
    $id_film        = $_POST['id_film'];
    $id_studio      = $_POST['id_studio'];
    $tanggal_tayang = $_POST['tanggal_tayang'];
    $jam_tayang     = $_POST['jam_tayang'];
    $harga          = $_POST['harga'];

    $hasil = $db->tambah_jadwal($id_jadwal, $id_film, $id_studio, $tanggal_tayang, $jam_tayang, $harga);
    if ($hasil) {
        $pesan = "<p style='color:green;'>✅ Jadwal berhasil ditambahkan!</p>";
    } else {
        $pesan = "<p style='color:red;'>❌ Gagal menambahkan jadwal.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Jadwal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 500px;
        }

        h2 {
            color: #e94560;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 12px;
            align-items: center;
        }

        .form-grid label {
            color: #e94560;
            font-weight: bold;
        }

        .form-grid input,
        .form-grid select {
            padding: 8px;
            border: 1px solid #444;
            border-radius: 4px;
            background-color: #0f3460;
            color: white;
            width: 100%;
        }

        /* Harga readonly tampak beda */
        input[readonly] {
            background-color: #1a1a2e !important;
            border: 1px solid #e94560 !important;
            color: #e94560 !important;
            font-weight: bold;
        }

        .btn-save {
            grid-column: span 2;
            margin-top: 5px;
        }

        .btn-save button {
            width: 100%;
            padding: 10px;
            background-color: #e94560;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 15px;
        }

        .btn-save button:hover {
            background-color: #c0392b;
        }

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
    <div class="container">
        <h2>🗓️ Tambah Jadwal Tayang</h2>
        <?= $pesan ?>

        <form method="POST" action="">
            <div class="form-grid">

                <label>ID Jadwal</label>
                <input type="text" name="id_jadwal" placeholder="JXXXX" required>

                <!-- Dropdown Film -->
                <label>ID Film</label>
                <select name="id_film" id="id_film">
                    <option value="">-- Pilih Film --</option>
                    <?php foreach ($films as $f) { ?>
                        <option value="<?= $f['id_film'] ?>">
                            <?= $f['id_film'] ?> | <?= $f['judul_film'] ?>
                        </option>
                    <?php } ?>
                </select>

                <!-- Dropdown Studio -->
                <label>ID Studio</label>
                <select name="id_studio">
                    <option value="">-- Pilih Studio --</option>
                    <?php foreach ($studios as $s) { ?>
                        <option value="<?= $s['id_studio'] ?>">
                            <?= $s['id_studio'] ?> | <?= $s['nama_studio'] ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Tanggal Tayang</label>
                <input type="date" name="tanggal_tayang" required>

                <label>Jam Tayang</label>
                <input type="time" name="jam_tayang" required>

                <!-- Harga otomatis terisi -->
                <label>Harga Tiket</label>
                <input type="number" name="harga" id="harga" readonly placeholder="Otomatis terisi...">

                <div class="btn-save">
                    <button type="submit" name="tambah">Tambah</button>
                </div>

            </div>
        </form>

        <a href="index.php">← Kembali ke Menu</a>
    </div>

    <script>
        function ambilHarga() {
            const select = document.getElementById('id_film');
            const option = select.options[select.selectedIndex];
            const harga = option.getAttribute('data-harga');

            document.getElementById('harga').value = harga ? harga : 0;
        }
    </script>

</body>

</html>