<?php
// register.php

// Memulai session
session_start();

// Jika user sudah login, arahkan ke dashboard
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: dashboard.php");
    exit;
}

// Menginclude file konfigurasi
require_once "config.php";

// Define variables dan inisialisasi dengan nilai kosong
 $username = $email = $password = "";
 $username_err = $email_err = $password_err = "";

// Proses data form saat form di-submit
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Validasi username
    if(empty(trim($_POST["username"]))){
        $username_err = "Mohon masukkan username.";
    } else {
        // Cek apakah username sudah ada
        $sql = "SELECT id FROM users WHERE username = ?";
        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = trim($_POST["username"]);
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                if(mysqli_stmt_num_rows($stmt) == 1){
                    $username_err = "Username ini sudah digunakan.";
                } else{
                    $username = trim($_POST["username"]);
                }
            } else{
                echo "Oops! Ada yang salah. Silakan coba lagi nanti.";
            }
            mysqli_stmt_close($stmt);
        }
    }

    // Validasi email
    if(empty(trim($_POST["email"]))){
        $email_err = "Mohon masukkan email.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Format email tidak valid.";
    } else {
        $email = trim($_POST["email"]);
    }

    // Validasi password
    if(empty(trim($_POST["password"]))){
        $password_err = "Mohon masukkan password.";
    } elseif(strlen(trim($_POST["password"])) < 6){
        $password_err = "Password minimal harus 6 karakter.";
    } else{
        $password = trim($_POST["password"]);
    }

    // Cek input error sebelum memasukkan ke database
    if(empty($username_err) && empty($email_err) && empty($password_err)){

        // Prepare statement insert
        $sql = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";

        if($stmt = mysqli_prepare($conn, $sql)){
            // Bind variables ke statement
            mysqli_stmt_bind_param($stmt, "sss", $param_username, $param_email, $param_password);

            // Set parameters
            $param_username = $username;
            $param_email = $email;
            // Buat hash password
            $param_password = password_hash($password, PASSWORD_DEFAULT);

            // Eksekusi statement
            if(mysqli_stmt_execute($stmt)){
                // Redirect ke halaman login
                header("location: index.html?status=registered");
            } else{
                echo "Something went wrong. Please try again later.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($conn);
}
?>