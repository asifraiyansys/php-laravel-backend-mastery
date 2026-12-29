<?php
declare(strict_types=1);

$oldName = __DIR__ . '/data.txt';

$newName = __DIR__ . '/old_data.txt';

if (file_exists($oldName)) {

    if (rename($oldName, $newName)) {

        echo "File renamed successfully!\n";

    } else {

        echo "Rename failed!\n";

    }

}