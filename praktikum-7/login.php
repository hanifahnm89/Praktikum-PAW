<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Login</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <button name="login">Login</button>
    </form>

    <a href="registrasi.php">Buat akun</a>

    <?php
    if(isset($_POST['login'])){
        $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
        $stmt->execute([$_POST['username']]);
        $user = $stmt->fetch();

        if($user && password_verify($_POST['password'], $user['password'])){
            $_SESSION['user'] = $user['id'];
            header("Location: dashboard.php");
        } else {
            echo "<p class='error'>Login gagal!</p>";
        }
    }
    ?>
</div>

</body>
</html>