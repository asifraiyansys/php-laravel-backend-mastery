<?php
declare(strict_types=1);

$file = __DIR__ . '/sample_data.txt';

// 1. Write file
echo "=== 1. Write ===\n";
file_put_contents($file, "Line 1: Hello Asif\n");
echo "Written to sample_data.txt\n";

// 2. Append to file
echo "\n=== 2. Append ===\n";
file_put_contents($file, "Line 2: Learning File Handling\n", FILE_APPEND);
echo "Appended new line\n";

// 3. Read file
echo "\n=== 3. Read ===\n";
if (file_exists($file)) {
    $content = file_get_contents($file);
    echo $content;
} else {
    echo "File not found!\n";
}

// 4. Read line by line (fopen/fgets)
echo "\n=== 4. Line by Line ===\n";
$handle = fopen($file, 'r');
if ($handle) {
    $lineNum = 1;
    while (($line = fgets($handle)) !== false) {
        echo "[$lineNum] " . trim($line) . "\n";
        $lineNum++;
    }
    fclose($handle);
}

// 5. Delete file
echo "\n=== 5. Delete ===\n";
if (file_exists($file)) {
    unlink($file);
    echo "Deleted sample_data.txt\n";
}

var_dump(file_exists($file)); // false