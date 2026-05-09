<?php
$handle = fopen("data.txt", "r");
if ($handle) {
    while (($line = fgets($handle)) !== false) { 
        echo $line . "<br>";
    }
    fclose($handle); 
}
?>