<?php
include "db_connect.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = $conn->query("SELECT * FROM users WHERE username='$username'");
    $user = $sql->fetch_assoc();

    if ($user && $password == $user['password']) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<link rel="stylesheet" href="css/login.css">
<body>
    <h2>Login Inventaris Sekolah</h2>
    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        Username: <input type="text" name="username"><br>
        Password: <input type="password" name="password"><br>
        <button type="submit" name="login">Login</button>
    </form>
    
    <p>Belum punya akun? <a href="register.php">Register</a></p>
</body>
</html>
