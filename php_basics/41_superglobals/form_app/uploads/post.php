<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    echo "Received: $name\n";
    exit;
}
?>
<form method="POST" action="post.php">
    <input type="text" name="name">
    <button type="submit">Send</button>
</form>