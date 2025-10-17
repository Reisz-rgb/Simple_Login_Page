<?php
session_start();
$username_valid = "abc";
$password_valid = "123";

if (!isset($_POST['username']) || !isset($_POST['password'])) {
    header("Location: index.html");
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];

if ($username === $username_valid && $password === $password_valid) {
    $_SESSION["login"][] = [
        "username" => $username,
        "password" => $password,
        "login_time" => date("Y-m-d H:i:s")
    ];

    echo "Selamat datang, " . $username . ", anda sudah login sebanyak " . count($_SESSION["login"]) . " kali.";

    echo '<br>';

    echo '<a href="logout.php">Logout</a>';

    echo '<pre>';
    var_dump($_SESSION["login"]);
} else {
    echo "Username atau password salah.";
    echo '<br>';
    echo '<a href="index.html">Kembali ke halaman login</a>';
}