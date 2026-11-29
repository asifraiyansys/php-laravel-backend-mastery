<?php
declare(strict_types=1);

// Variables
$name = "Asif";
$age = 26;
$isDev = true;
$salary = 50000.50;
$nothing = null;

// Type দেখা
var_dump($name);
var_dump($age);
var_dump($isDev);
var_dump($salary);
var_dump($nothing);

echo "\n---\n";

// Type check
echo gettype($age) . "\n";
echo is_int($age) ? "yes\n" : "no\n";

echo "\n---\n";

// Strict type test
function add(int $a, int $b): int {
    return $a + $b;
}

echo add(10, 20) . "\n";