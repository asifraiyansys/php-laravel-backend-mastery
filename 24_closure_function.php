<?php
    declare(strict_types=1);

    $message = "Welcome";

    $greet = function(string $name) use($message) {
       echo $message . " to ". $name."\n";
    };

    $greet("PHP");

?>