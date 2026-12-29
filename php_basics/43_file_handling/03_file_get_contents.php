<?php

    declare(strict_types=1);
   
    $file = __DIR__ . 'data.txt';

    $content = file_get_contents($file);

    echo "Information: $content\n";

?>