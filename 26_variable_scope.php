<?php
declare(strict_types=1);

// Global Variable
$greet = "Welcome to PHP";

function message() {
    // Access Global Variable
    global $greet;

    // Local Variable
    $name = "Asif Raiyan";

    echo "Hi " . $name . ", " . $greet;
}

message();
?>
