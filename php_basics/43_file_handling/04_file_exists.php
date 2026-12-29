<?php

    declare(strict_types=1);
   
    $file = __DIR__ . 'data.txt';

    if(file_exists($file)) {
        echo "Data Exists.\n";
    } else{
        echo "Student file not found!\n";
    }

?>