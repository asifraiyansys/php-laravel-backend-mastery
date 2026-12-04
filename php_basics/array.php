<?php
declare(strict_types=1);

// 1. Indexed array
echo "=== Indexed ===\n";
$fruits = ["apple", "banana", "mango"];
echo $fruits[0] . "\n";
$fruits[] = "orange";
echo count($fruits) . "\n";

// 2. Associative array
echo "\n=== Associative ===\n";
$user = [
    "name" => "Asif",
    "age" => 26,
    "is_dev" => true,
];
echo $user["name"] . "\n";
echo $user["age"] . "\n";

// 3. Multi-dimensional
echo "\n=== Multi-dimensional ===\n";
$users = [
    ["name" => "Asif", "age" => 26],
    ["name" => "Raiyan", "age" => 24],
];
foreach ($users as $u) {
    echo $u["name"] . " - " . $u["age"] . "\n";
}

// 4. array_map
echo "\n=== array_map ===\n";
$numbers = [1, 2, 3, 4, 5];
$doubled = array_map(fn($n) => $n * 2, $numbers);
print_r($doubled);

// 5. array_filter
echo "\n=== array_filter ===\n";
$even = array_filter($numbers, fn($n) => $n % 2 === 0);
print_r($even);

// 6. array_reduce
echo "\n=== array_reduce ===\n";
$sum = array_reduce($numbers, fn($c, $n) => $c + $n, 0);
echo $sum . "\n";

// 7. sort
echo "\n=== sort ===\n";
$unsorted = [3, 1, 4, 2, 5];
sort($unsorted);
print_r($unsorted);

// 8. in_array
echo "\n=== in_array ===\n";
var_dump(in_array("banana", $fruits));

// 9. array_keys / array_values
echo "\n=== keys/values ===\n";
print_r(array_keys($user));
print_r(array_values($user));