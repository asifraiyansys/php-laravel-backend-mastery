<?php
    declare(strict_types=1);

    $result = function(string $name) : string {
        return "Welcome to $name\n";
    };

     $msg = $result("PHP");

    echo $msg;

?>