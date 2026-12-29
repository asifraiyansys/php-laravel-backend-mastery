<?php

    declare(strict_types=1);
   
    $file = __DIR__ . 'data.txt';

    file_put_contents($file, "Good, Morning!", FILE_APPEND);

    echo "Data appended successfully!\n";

?>