<?php
include "db_connect.php";
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Barang</title>
    <link rel="stylesheet" href="css/barang.css?v=1">
</head>
<body>
    <h2>Inventaris Sekolah</h2>

    <div class="tombol-container">
        <?php if ($user['role'] == 'admin'): ?>
            <a href="add_barang.php" class="btn-tambah">Tambah Barang</a>
        <?php endif; ?>
        <a href="index.php" class="btn-kembali">Kembali ke Menu Utama</a>
    </div>

    <table class="tabel-barang">
        <tr>
            <th>Kode</th>
            <th>Nama</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Lokasi</th>
            <th>Sumber</th>
            <th>Tahun_Perolehan</th>
            <th>Harga</th>
            <th>Keterangan</th>
            <?php if ($user['role'] == 'admin') echo "<th>Aksi</th>"; ?>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM barang");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['kode_barang']}</td>
                <td>{$row['nama_barang']}</td>
                <td>{$row['jumlah']}</td>
                <td>{$row['kondisi']}</td>
                <td>{$row['lokasi']}</td>
                <td>{$row['sumber']}</td>
                <td>{$row['tahun_perolehan']}</td>
                <td>{$row['harga']}</td>
                <td>{$row['keterangan']}</td>";

            if ($user['role'] == 'admin') {
                echo "<td>
                        <a href='edit_barang.php?id={$row['id']}'>Edit</a> | 
                        <a href='hapus_barang.php?id={$row['id']}'>Hapus</a>
                      </td>";
            }
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
