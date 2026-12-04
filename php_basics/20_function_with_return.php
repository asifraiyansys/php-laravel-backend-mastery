<?php
    declare(strict_types=1);

    function showID(int $id): int {
        return $id;
    }

    $user_id = showID(101);
    echo $user_id . "\n";
?>