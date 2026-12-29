<?php
declare(strict_types=1);

$source = __DIR__ . '/data.txt';

$destination = __DIR__ . '/data_backup.txt';


if(file_exists($source)) {
    if(copy($source, $destination)) {
        echo "File copied successfully!\n";
    } else {
        echo "Copy failed!\n";
    }
}

?>