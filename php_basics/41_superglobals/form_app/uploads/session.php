<?php
declare(strict_types=1);

session_start();   

if (!isset($_SESSION['count'])) {
    $_SESSION['count'] = 0;
}
$_SESSION['count']++;

echo "Count: " . $_SESSION['count'] . "\n";
echo "Session ID: " . session_id() . "\n";

if (isset($_GET['reset'])) {
    session_destroy();
    echo "Session destroyed.\n";
}