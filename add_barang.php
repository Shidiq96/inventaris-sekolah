<?php
include "db_connect.php";
if ($_SESSION['user']['role'] != 'admin') {
    die("Akses ditolak!");
}

if (isset($_POST['simpan'])) {
    $sql = "INSERT INTO barang (kode_barang, nama_barang, merk, spesifikasi, jumlah, kondisi, lokasi, sumber, tahun_perolehan, harga, keterangan) 
            VALUES ('{$_POST['kode_barang']}','{$_POST['nama_barang']}','{$_POST['merk']}','{$_POST['spesifikasi']}','{$_POST['jumlah']}',
                    '{$_POST['kondisi']}','{$_POST['lokasi']}','{$_POST['sumber']}','{$_POST['tahun_perolehan']}','{$_POST['harga']}','{$_POST['keterangan']}')";
    $conn->query($sql);
    header("Location: barang.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="css/add_barang.css">
</head>
<body>
    <h2>Tambah Barang</h2>
    <form method="post">
        <label>Kode Barang:</label>
        <input type="text" name="kode_barang" required>

        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" required>

        <label>Merk:</label>
        <input type="text" name="merk">

        <label>Spesifikasi:</label>
        <textarea name="spesifikasi"></textarea>

        <label>Jumlah:</label>
        <input type="number" name="jumlah" required>

        <label>Kondisi:</label>
        <select name="kondisi">
            <option>Baik</option>
            <option>Rusak Ringan</option>
            <option>Rusak Berat</option>
        </select>

        <label>Lokasi:</label>
        <input type="text" name="lokasi">

        <label>Sumber:</label>
        <input type="text" name="sumber">

        <label>Tahun Perolehan:</label>
        <input type="number" name="tahun_perolehan">

        <label>Harga:</label>
        <input type="number" name="harga">

        <label>Keterangan:</label>
        <textarea name="keterangan"></textarea>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>