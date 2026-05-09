<?php
session_start();


if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] !== "admin") {
    die("<div style='text-align:center; margin-top:50px; font-family:sans-serif;'>Akses Ditolak! Ini khusus Admin. <br><br><a href='login.php' style='padding:10px; background:#007bff; color:white; text-decoration:none; border-radius:5px;'>Login di sini</a></div>");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman A</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 50px;
            display: flex;
            justify-content: center;
        }
        .dashboard-card {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .btn {
            display: inline-block;
            margin: 10px 5px;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        .btn-blue { background-color: #007bff; }
        .btn-gray { background-color: #6c757d; }
        .btn-red { background-color: #dc3545; }
        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>
    <div class="dashboard-card">
        <h2 style="color: #333;">Halaman A</h2>
        <p>Selamat datang, <strong style="color:#007bff;"><?php echo $_SESSION["username"]; ?></strong>.</p>
        <p style="color: #666; margin-bottom: 30px;">Anda saat ini memiliki hak akses sebagai <b>Admin</b>.</p>
        
        <div>
            <a href="halaman_b.php" class="btn btn-blue">Ke Halaman B</a>
            <a href="halaman_c.php" class="btn btn-gray">Ke Halaman C</a>
            <a href="logout.php" class="btn btn-red">Logout</a>
        </div>
    </div>
</body>
</html>