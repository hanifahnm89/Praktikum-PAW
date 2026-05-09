<?php
$data = "Haloo guys!!! \n";
file_put_contents("catatan.txt", $data);

$file = "catatan.txt";
$content = file_get_contents($file);
echo ($content);
?>