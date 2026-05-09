<?php

function tambah($x, $y){
    return $x+$y;
}

echo "Penjumlahan 11 + 12 = " . tambah(11, 12). "<br>";
echo "Penjumlahan 12 + 13= ". tambah(12, 13). "<br>";

function hitungPanjangTeks($teks){
    return strlen($teks);
}

echo "panjang string 'FILKOM' = " . hitungPanjangTeks("FILKOM") . "<br>";
echo "panjang string 'Informatika' = " . hitungPanjangTeks("Informatika") . "<br>";


