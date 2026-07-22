<?php
// login.php

// Memulai session
session_start();

// Menginclude file konfigurasi
require_once "config.php";

// Define variables dan inisialisasi
 $username = $password = "";
 $username_err = $password_err = $login_err = "";

// Proses data form saat form di-submit
if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Cek apakah username kosong
    if(empty(trim($_POST["username"]))){
        $username_err = "Mohon masukkan username.";
    } else{
        $username = trim($_POST["username"]);
    }

    // Cek apakah password kosong
    if(empty(trim($_POST["password"]))){
        $password_err = "Mohon masukkan password.";
    } else{
        $password = trim($_POST["password"]);
    }

    // Validasi kredensial
    if(empty($username_err) && empty($password_err)){
        // Prepare statement select
        $sql = "SELECT id, username, password_hash FROM users WHERE username = ?";

        if($stmt = mysqli_prepare($conn, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = $username;

            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);

                // Cek apakah username ada, jika ya, verifikasi password
                if(mysqli_stmt_num_rows($stmt) == 1){
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if(mysqli_stmt_fetch($stmt)){
                        if(password_verify($password, $hashed_password)){
                            // Password benar, mulai session baru
                            session_start();
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;

                            // Redirect user ke dashboard
                            header("location: dashboard.php");
                        } else{
                            // Password salah
                            $login_err = "Username atau password tidak valid.";
                        }
                    }
                } else{
                    // Username tidak ada
                    $login_err = "Username atau password tidak valid.";
                }
            } else{
                echo "Oops! Ada yang salah. Silakan coba lagi nanti.";
            }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($conn);
}
?>