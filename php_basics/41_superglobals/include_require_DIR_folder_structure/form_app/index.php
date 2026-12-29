<?php
declare(strict_types=1);

$config = require __DIR__ . '/config/app.php';
$title  = 'Home';

require __DIR__ . '/includes/header.php';
?>

<main>
    <h2>Welcome to <?= $config['app_name'] ?></h2>
    <p>This page uses shared header and footer.</p>
</main>

<?php
require __DIR__ . '/includes/footer.php';