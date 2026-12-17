<?php
declare(strict_types=1);

$name = $_GET['name'] ?? '';

echo "Without escape: " . $name . "\n";
echo "\nWith escape: " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "\n";