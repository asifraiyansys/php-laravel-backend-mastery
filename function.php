<?php
declare(strict_types=1);

// 1. Basic function
echo "=== Basic ===\n";
function greet() {
    echo "Hello, Asif!\n";
}
greet();

// 2. Parameters
echo "\n=== Parameters ===\n";
function greetName($name) {
    echo "Hello, $name!\n";
}
greetName("Asif");
greetName("Raiyan");

// 3. Return value
echo "\n=== Return ===\n";
function add($a, $b) {
    return $a + $b;
}
echo add(10, 20) . "\n";

// 4. Default parameter
echo "\n=== Default ===\n";
function greetDefault($name = "Guest") {
    echo "Hello, $name!\n";
}
greetDefault("Asif");
greetDefault();

// 5. Type declarations
echo "\n=== Type Declarations ===\n";
function addTyped(int $a, int $b): int {
    return $a + $b;
}
echo addTyped(10, 20) . "\n";

// 6. Static variable
echo "\n=== Static ===\n";
function counter() {
    static $count = 0;
    $count++;
    echo $count . "\n";
}
counter();
counter();
counter();

// 7. Anonymous function
echo "\n=== Anonymous ===\n";
$multiply = function($a, $b) {
    return $a * $b;
};
echo $multiply(5, 3) . "\n";

// 8. Closure with use
echo "\n=== Closure ===\n";
$message = "Hello";
$greetClosure = function($name) use ($message) {
    return "$message, $name!";
};
echo $greetClosure("Asif") . "\n";

// 9. Arrow function
echo "\n=== Arrow ===\n";
$divide = fn($a, $b) => $a / $b;
echo $divide(10, 2) . "\n";