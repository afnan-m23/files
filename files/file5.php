<?php
//قرائه الملف سطر سطر
$file = fopen("data.txt", "r");

while(!feof($file)) {
    echo fgets($file) . "<br>";
}

fclose($file);
?>
