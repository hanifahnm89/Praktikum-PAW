<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Delete</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Hapus Akun</h2>
    <p>Yakin?</p>

    <form method="POST">
        <button name="delete" class="btn-danger">Hapus</button>
    </form>

    <a href="dashboard.php">Batal</a>

    <?php
    if(isset($_POST['delete'])){
        $stmt = $conn->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$_SESSION['user']]);
        session_destroy();
        header("Location: registrasi.php");
    }
    ?>
</div>

</body>
</html>