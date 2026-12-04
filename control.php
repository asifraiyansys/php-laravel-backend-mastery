<?php
declare(strict_types=1);

// 1. Arithmetic
echo "=== Arithmetic ===\n";
echo 10 + 3 . "\n";      // 13
echo 10 % 3 . "\n";      // 1
echo 2 ** 3 . "\n";      // 8

// 2. Comparison
echo "\n=== Comparison ===\n";
var_dump(10 == "10");    // true  (danger)
var_dump(10 === "10");   // false (safe)

// 3. Logical
echo "\n=== Logical ===\n";
var_dump(true && false); // false
var_dump(true || false); // true
var_dump(!true);         // false

// 4. if/else
echo "\n=== if/else ===\n";
$age = 20;
if ($age >= 18) {
    echo "Adult\n";
} else {
    echo "Minor\n";
}

// 5. switch
echo "\n=== switch ===\n";
$day = "sat";
switch ($day) {
    case "sat":
    case "sun":
        echo "Weekend\n";
        break;
    default:
        echo "Weekday\n";
}

// 6. for loop
echo "\n=== for ===\n";
for ($i = 1; $i <= 5; $i++) {
    echo $i . "\n";
}

// 7. while loop
echo "\n=== while ===\n";
$i = 1;
while ($i <= 3) {
    echo $i . "\n";
    $i++;
}

// 8. foreach
echo "\n=== foreach ===\n";
$names = ["Asif", "Raiyan", "Dev"];
foreach ($names as $index => $value) {
    echo "$index: $value\n";
}

// 9. break/continue
echo "\n=== break ===\n";
for ($i = 1; $i <= 5; $i++) {
    if ($i == 3) break;
    echo $i . "\n";
}

echo "\n=== continue ===\n";
for ($i = 1; $i <= 5; $i++) {
    if ($i == 3) continue;
    echo $i . "\n";
}