<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config/app.php';
$title  = 'About';

require __DIR__ . '/../includes/header.php';
?>

<main>
    <h2>About</h2>
    <p>Same header and footer, different content.</p>
</main>

<?php
require __DIR__ . '/../includes/footer.php';