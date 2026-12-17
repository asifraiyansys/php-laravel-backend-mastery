<?php
declare(strict_types=1);

if (!isset($_COOKIE['theme'])) {
    setcookie('theme', 'dark', time() + 3600);   // 1 hour
    echo "Cookie set: theme=dark\n";
    echo "Reload the page to read it.\n";
    exit;
}

echo "Theme: " . $_COOKIE['theme'] . "\n";

if (isset($_GET['delete'])) {
    setcookie('theme', '', time() - 3600);
    echo "Cookie deleted. Reload to confirm.\n";
}