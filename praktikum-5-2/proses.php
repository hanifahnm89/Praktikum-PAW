<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") { 

    $nama = htmlspecialchars($_POST['nama']);
    $nim = htmlspecialchars($_POST['nim']);
    $email = htmlspecialchars($_POST['email']);

    
    $data_simpan = "Nama: $nama | NIM: $nim | Email: $email" . PHP_EOL;

    
    $file = fopen("data_mahasiswa.txt", "a");
    
    if ($file) {
        fwrite($file, $data_simpan);
        fclose($file); 
        echo "<h3>Data Berhasil Disimpan!</h3>";
        echo "<p>Nama: $nama <br> NIM: $nim <br> Email: $email</p>";
        echo "<a href='form.html'>Kembali ke Form</a>";
    } else {
        echo "Gagal membuka file untuk menyimpan data.";
    }
}
?>