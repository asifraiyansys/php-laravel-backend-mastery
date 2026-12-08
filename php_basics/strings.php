<?php
declare(strict_types=1);

// 1. Single vs Double quote
echo "=== Quote ===\n";
$name = "Asif";
echo 'Hello, $name' . "\n";    // literal
echo "Hello, $name" . "\n";    // interpolate

// 2. Interpolation
echo "\n=== Interpolation ===\n";
$age = 26;
echo "Name: $name, Age: $age\n";
echo "Name: {$name}, Age: {$age}\n";

// 3. Basic functions
echo "\n=== Basic ===\n";
echo strlen("Hello") . "\n";           // 5
echo strtoupper("hello") . "\n";       // HELLO
echo strtolower("HELLO") . "\n";       // hello
echo ucfirst("hello world") . "\n";    // Hello world
echo ucwords("hello world") . "\n";    // Hello World

// 4. Trim
echo "\n=== Trim ===\n";
$s = "  hello  ";
echo "[" . trim($s) . "]\n";     // [hello]
echo "[" . ltrim($s) . "]\n";    // [hello  ]
echo "[" . rtrim($s) . "]\n";    // [  hello]

// 5. Replace & search
echo "\n=== Replace/Search ===\n";
$text = "Hello World";
echo str_replace("World", "Asif", $text) . "\n";
var_dump(str_contains($text, "World"));
var_dump(str_starts_with($text, "Hello"));
var_dump(str_ends_with($text, "World"));

// 6. Substring & split
echo "\n=== Substr/Split ===\n";
echo substr($text, 0, 5) . "\n";   // Hello
echo substr($text, 6) . "\n";      // World

$csv = "Asif,Raiyan,26";
$parts = explode(",", $csv);
print_r($parts);

echo implode(" | ", $parts) . "\n";

// 7. sprintf
echo "\n=== sprintf ===\n";
echo sprintf("Name: %s, Age: %d\n", $name, $age);
printf("Pi: %.2f\n", 3.14159);

// 8. Heredoc
echo "\n=== Heredoc ===\n";
$text = <<<TEXT
Hello, $name!
Multi-line string here.
TEXT;
echo $text . "\n";

// 9. Nowdoc
echo "\n=== Nowdoc ===\n";
$text = <<<'TEXT'
Hello, $name!
Literal text.
TEXT;
echo $text . "\n";