<?php
include 'config.php';
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Dashboard</h2>
    <p>Login berhasil!</p>

    <a href="edit_profile.php"><button>Edit Profil</button></a>
    <a href="delete_account.php"><button class="btn-danger">Hapus Akun</button></a>
    <a href="logout.php">Logout</a>
</div>

</body>
</html>