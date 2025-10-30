<?php
include "db_connect.php";
if ($_SESSION['user']['role'] != 'admin') {
    die("Akses ditolak!");
}
$id = $_GET['id'];
$conn->query("DELETE FROM barang WHERE id=$id");
header("Location: barang.php");