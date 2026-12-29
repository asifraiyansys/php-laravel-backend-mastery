<?php
declare(strict_types=1);

$file = __DIR__ . '/data.txt';

if(file_exists($file)) {

    $size = filesize($file);

    echo "File Size: " . $size . " bytes\n";
}


?>