<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h2>Edit Profil</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username baru">
        <button name="update">Update</button>
    </form>

    <a href="dashboard.php">Kembali</a>

    <?php
    if(isset($_POST['update'])){
        $stmt = $conn->prepare("UPDATE users SET username=? WHERE id=?");
        $stmt->execute([$_POST['username'], $_SESSION['user']]);
        echo "<p class='success'>Berhasil update!</p>";
    }
    ?>
</div>

</body>
</html>