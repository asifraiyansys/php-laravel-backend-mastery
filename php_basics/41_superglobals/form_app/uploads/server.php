<?php
    declare(strict_types=1);

    echo "Method: " . $_SERVER['REQUEST_METHOD'] . "\n";
    echo "URI: " . $_SERVER['REQUEST_URI'] . "\n";
    echo "IP: " . $_SERVER['REMOTE_ADDR'] . "\n";
    echo "HOST: " . $_SERVER['HTTP_HOST'] . "\n";
?>