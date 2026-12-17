<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form.php');
    exit;
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';

$errors = [];

if (empty($name)) {
    $errors[] = "Name required";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email";
}

if (!is_numeric($age) || (int)$age < 1 || (int)$age > 120) {
    $errors[] = "Invalid age (1-120)";
}

if (!empty($errors)) {
    foreach ($errors as $error) {
        echo "❌ Error: $error\n";
    }
    exit;
}

echo "Success!\n";
echo "Name: " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "\n";
echo "Email: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "\n";
echo "Age: " . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . "\n";