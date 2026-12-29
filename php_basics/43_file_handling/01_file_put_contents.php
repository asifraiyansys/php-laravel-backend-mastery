<?php
declare(strict_types=1);

$file = __DIR__ . '/data.txt';

file_put_contents($file, "Hi, Asif\n");

echo "File Successfully Saved.\n";

?>