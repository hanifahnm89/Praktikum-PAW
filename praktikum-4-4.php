<?php

$jurusan = ["teknik informatika", "teknik komputer", "ilmu komputer", "sistem informasi", "teknologi informasi", "pendidikan teknologi informasi"];

echo "Daftar Jurusan di FILKOM:<br>";
foreach ($jurusan as $j) {
    echo "- " . ucwords($j) . "<br>";
}

echo "<br>";

$data_diri = [
    "Nama" => "Hanifah Nur Mawaddah",
    "Panggilan" => "Ifha",
    "Hobi" => "Sistem Analisis",
    "Domisili" => "Malang"
];

echo "Data Diri:<br>";
foreach ($data_diri as $kunci => $nilai) {
    echo "<strong>$kunci</strong>: $nilai <br>";
}
?>
