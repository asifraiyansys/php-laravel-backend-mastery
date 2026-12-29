<?php
    declare(strict_types=1);
    
    $file = __DIR__ . '/data.txt';

    $handle = fopen($file, 'w');

    if($handle !== false) {
        fwrite($handle, "Learning PHP\n");
        fwrite($handle, "Learning Laravel\n");
        fclose($handle);

        echo "Data written successfully\n";
    }

?>