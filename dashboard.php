<?php
// Inisialisasi session
session_start();

// Cek jika user sudah login, jika tidak, arahkan ke halaman login
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang - Toko Top Up</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        h1 { color: #333; }
        p { font-size: 18px; }
        a { text-decoration: none; padding: 10px 20px; background-color: #f44336; color: white; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Selamat, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>!</h1>
    <p>Anda berhasil masuk ke halaman utama toko top-up.</p>
    <p>
        <a href="logout.php">Keluar</a>
    </p>
</body>
</html>