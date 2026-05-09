<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];


    if ($username === "admin" && $password === "admin123") {
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;
        $_SESSION["role"] = "admin";
        header("location: halaman_a.php");
        exit;
    } 
    
    elseif ($username === "member" && $password === "member123") {
        $_SESSION["loggedin"] = true;
        $_SESSION["username"] = $username;
        $_SESSION["role"] = "member";
        header("location: halaman_b.php");
        exit;
    } 

    else {
        echo "Username atau password salah! <a href='login.php'>Kembali ke Login</a>";
    }
}
?>