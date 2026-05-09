<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Halaman C</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; padding: 50px; display: flex; justify-content: center; }
        .dashboard-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; max-width: 500px; width: 100%; }
        .status-box { background: #f1f3f5; padding: 15px; border-radius: 8px; margin-bottom: 25px; }
        .btn { display: inline-block; margin: 10px 5px; padding: 10px 20px; color: white; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .btn-blue { background-color: #007bff; }
        .btn-red { background-color: #dc3545; }
        .btn:hover { opacity: 0.8; }
    </style>
</head>
<body>
    <div class="dashboard-card">
        <h2 style="color: #333;">Halaman C</h2>
        <p style="color: #666;">Halaman ini bersifat <b>publik</b> dan dapat diakses oleh siapa saja.</p>
        
        <div class="status-box">
            <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                <p style="margin: 0;">Status Anda: Login sebagai <b style="text-transform: capitalize; color:#007bff;"><?php echo $_SESSION["role"]; ?></b></p>
            <?php else: ?>
                <p style="margin: 0;">Status Anda: <b style="color:#dc3545;">Belum Login</b></p>
            <?php endif; ?>
        </div>

        <div>
            <?php if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                <?php if($_SESSION["role"] === "admin"): ?>
                    <a href="halaman_a.php" class="btn btn-blue">Ke Halaman A</a>
                <?php endif; ?>
                <a href="halaman_b.php" class="btn btn-blue">Ke Halaman B</a>
                <a href="logout.php" class="btn btn-red">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-blue">Login Sekarang</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>