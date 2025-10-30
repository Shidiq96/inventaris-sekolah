<?php
include "db_connect.php";
if ($_SESSION['user']['role'] != 'admin') {
    die("Akses ditolak!");
}
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM barang WHERE id=$id")->fetch_assoc();

if (isset($_POST['update'])) {
    $sql = "UPDATE barang SET 
            kode_barang='{$_POST['kode_barang']}',
            nama_barang='{$_POST['nama_barang']}',
            merk='{$_POST['merk']}',
            spesifikasi='{$_POST['spesifikasi']}',
            jumlah='{$_POST['jumlah']}',
            kondisi='{$_POST['kondisi']}',
            lokasi='{$_POST['lokasi']}',
            sumber='{$_POST['sumber']}',
            tahun_perolehan='{$_POST['tahun_perolehan']}',
            harga='{$_POST['harga']}',
            keterangan='{$_POST['keterangan']}'
            WHERE id=$id";
    $conn->query($sql);
    header("Location: barang.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Barang</title>
    <link rel="stylesheet" href="css/edit_barang.css">
</head>
<body>
    <h2>Edit Barang</h2>
    <form method="post">
        <label>Kode Barang:</label>
        <input type="text" name="kode_barang" value="<?= $data['kode_barang']; ?>">

        <label>Nama Barang:</label>
        <input type="text" name="nama_barang" value="<?= $data['nama_barang']; ?>">

        <label>Merk:</label>
        <input type="text" name="merk" value="<?= $data['merk']; ?>">

        <label>Spesifikasi:</label>
        <textarea name="spesifikasi"><?= $data['spesifikasi']; ?></textarea>

        <label>Jumlah:</label>
        <input type="number" name="jumlah" value="<?= $data['jumlah']; ?>">

        <label>Kondisi:</label>
        <select name="kondisi">
            <option <?= $data['kondisi']=='Baik'?'selected':''; ?>>Baik</option>
            <option <?= $data['kondisi']=='Rusak Ringan'?'selected':''; ?>>Rusak Ringan</option>
            <option <?= $data['kondisi']=='Rusak Berat'?'selected':''; ?>>Rusak Berat</option>
        </select>

        <label>Lokasi:</label>
        <input type="text" name="lokasi" value="<?= $data['lokasi']; ?>">

        <label>Sumber:</label>
        <input type="text" name="sumber" value="<?= $data['sumber']; ?>">

        <label>Tahun Perolehan:</label>
        <input type="number" name="tahun_perolehan" value="<?= $data['tahun_perolehan']; ?>">

        <label>Harga:</label>
        <input type="number" name="harga" value="<?= $data['harga']; ?>">

        <label>Keterangan:</label>
        <textarea name="keterangan"><?= $data['keterangan']; ?></textarea>

        <button type="submit" name="update">Update</button>
    </form>

    <a href="barang.php" class="back-btn">← Kembali ke Daftar Barang</a>
</body>
</html>
