<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $f = $_FILES['photo'] ?? null;

    if ($f) {
        echo "Name: " . $f['name'] . "\n";
        echo "Type: " . $f['type'] . "\n";
        echo "Size: " . $f['size'] . "\n";
        echo "Tmp: " . $f['tmp_name'] . "\n";
        echo "Error: " . $f['error'] . "\n";

        move_uploaded_file($f['tmp_name'], "uploads/" . $f['name']);
        echo "Saved: uploads/" . $f['name'] . "\n";
    }
    exit;
}
?>
<form method="POST" enctype="multipart/form-data">
    <input type="file" name="photo">
    <button type="submit">Upload</button>
</form>