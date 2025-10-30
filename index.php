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
    <title>Dashboard Inventaris</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h2>Selamat datang, <span class="username"><?php echo htmlspecialchars($user['username']); ?></span> 
            (<span class="role"><?php echo htmlspecialchars($user['role']); ?></span>)</h2>
        </header>

        <main class="dashboard-content">
            <div class="button-group">
                <button class="btn btn-primary" onclick="location.href='barang.php'">Lihat Inventaris</button>
                <button class="btn btn-danger" onclick="location.href='logout.php'">Logout</button>
            </div>
        </main>
    </div>
</body>
</html>
