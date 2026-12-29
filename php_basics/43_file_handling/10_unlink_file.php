<?php
declare(strict_types=1);

$file = __DIR__ . '/data_backup.txt';


if (file_exists($file)) {

    if (unlink($file)) {

        echo "File deleted successfully!\n";

    } else {

        echo "Delete failed!\n";

    }

} else {
    "File does not exist!";
}