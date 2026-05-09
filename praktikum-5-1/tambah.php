<?php
$filename = "catatan.txt";
$handle = fopen($filename, "a");
$tambahan = "Baris baru \n";

if ($handle) {
    fwrite($handle, $tambahan);
    fclose($handle);
}

$isi = file_get_contents($filename);
echo ($isi);
?>