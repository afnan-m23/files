<?php
//fopen,ferite,fread
$file = fopen("data.txt", "w"); 
fwrite($file, "Writing using fwrite");
fclose($file);
?>
