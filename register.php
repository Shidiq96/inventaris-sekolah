<?php
include "db_connect.php";

if (isset($_POST['register'])) {
    $username = isset($_POST['username']) ? $_POST['username'] : '';
    $nama     = isset($_POST['nama_lengkap']) ? $_POST['nama_lengkap'] : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $role     = isset($_POST['role']) ? $_POST['role'] : 'siswa';

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $sql = "INSERT INTO users (username, password, role, nama_lengkap) 
                VALUES ('$username', '$password', '$role', '$nama')";
        if ($conn->query($sql)) {
            $success = "Pendaftaran berhasil! Silakan login.";
        } else {
            $error = "Terjadi kesalahan: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<link rel="stylesheet" href="css/login.css">
<body>
    <h2>Registrasi Akun</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <?php if (!empty($success)) echo "<p style='color:green;'>$success</p>"; ?>

    <form method="post">
        Nama Lengkap: <input type="text" name="nama_lengkap" required><br>
        Username: <input type="text" name="username" required><br>
        Password: <input type="password" name="password" required><br>
        Role:
        <select name="role">
            <option value="siswa">Siswa</option>
            <option value="admin">Admin</option>
        </select><br>
        <button type="submit" name="register">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</body>
</html>
