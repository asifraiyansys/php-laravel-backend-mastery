<?php
declare(strict_types=1);

// 1. Custom Exception
class AgeException extends Exception {}

function checkAge(int $age): void {
    if ($age < 18) {
        throw new AgeException("Age must be 18+, got: $age");
    }
    echo "Welcome! Age $age is valid.\n";
}

// 2. Try / Catch / Finally
echo "=== Test 1: Valid ===\n";
try {
    checkAge(20);
} catch (AgeException $e) {
    echo "Error: " . $e->getMessage() . "\n";
} finally {
    echo "Done checking.\n";
}

echo "\n=== Test 2: Invalid ===\n";
try {
    checkAge(15);
} catch (AgeException $e) {
    echo "Error [Code " . $e->getCode() . "]: " . $e->getMessage() . "\n";
} finally {
    echo "Done checking.\n";
}

// 3. Built-in Exception (Division by zero check)
echo "\n=== Test 3: Division ===\n";
try {
    $denominator = 0;
    if ($denominator === 0) {
        throw new Exception("Cannot divide by zero", 100);
    }
    echo 10 / $denominator;
} catch (Exception $e) {
    echo "Caught: " . $e->getMessage() . " (Code: " . $e->getCode() . ")\n";
}

// 4. Multiple catch blocks
echo "\n=== Test 4: Multiple Catch ===\n";
try {
    checkAge(10);
} catch (AgeException $e) {
    echo "Custom caught: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "General caught: " . $e->getMessage() . "\n";
}