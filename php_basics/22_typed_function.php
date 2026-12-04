<?php

declare(strict_types=1);

    function greet (string $programName): String {
        return "Welcome to $programName\n";
    }

    $message = greet("PHP");

    echo $message;

?>