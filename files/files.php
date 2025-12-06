<?php
$file = 'example.txt';

// كتابة داخل الملف سيتم انشاء ملف txt
file_put_contents($file, "Hello, this is a test file!");

echo "File created successfully!";
?>
