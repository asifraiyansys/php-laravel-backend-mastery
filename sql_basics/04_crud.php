<?php
declare(strict_types=1);

require __DIR__ . '/03_db.php';

// 1. INSERT
echo "=== 1. INSERT ===\n";
$stmt = $pdo->prepare(
    "INSERT INTO users (name, email, age) VALUES (:name, :email, :age) RETURNING id"
);
$stmt->execute([
    ':name'  => 'PDO User',
    ':email' => 'pdo_' . time() . '@example.com',
    ':age'   => 28,
]);
$newId = $stmt->fetchColumn();
echo "Inserted ID: $newId\n\n";

// 2. SELECT ALL
echo "=== 2. SELECT ALL ===\n";
$stmt = $pdo->query("SELECT id, name, email, age FROM users ORDER BY id");
foreach ($stmt->fetchAll() as $u) {
    echo "{$u['id']} | {$u['name']} | {$u['email']} | {$u['age']}\n";
}
echo "\n";

// 3. UPDATE
echo "=== 3. UPDATE ===\n";
$stmt = $pdo->prepare("UPDATE users SET age = :age WHERE id = :id");
$stmt->execute([':age' => 29, ':id' => $newId]);
echo "Updated ID $newId -> age 29\n\n";

// 4. DELETE
echo "=== 4. DELETE ===\n";
$stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
$stmt->execute([':id' => $newId]);
echo "Deleted ID $newId\n";