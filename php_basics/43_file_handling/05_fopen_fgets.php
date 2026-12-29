<?php
    declare(strict_types=1);

    $file = __DIR__ . '/data.txt';

    $handle = fopen($file, 'r');

    if($handle !== false) {
        $lineNumber = 1;

        while(($line = fgets($handle)) !== false) {
            echo "Line $lineNumber: " . trim($line) . "\n";
             $lineNumber++;
        }

        fclose($handle);
    } else {
        echo "Unable to open file!\n";
    }
?>