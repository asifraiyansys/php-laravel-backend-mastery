<?php
declare(strict_types=1);

$name = $_GET['name'] ?? 'Guest';
$age  = $_GET['age'] ?? 'unknown';

echo "Name: $name\n";
echo "Age: $age\n";

?>