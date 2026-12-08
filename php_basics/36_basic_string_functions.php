<?php
    // strlen()
    echo strlen("PHP") . "\n";

    // strtoupper()
    echo strtoupper("php") . "\n";

    // strtolower()
    echo strtolower("PHP") . "\n";

    // ucfirst()
    echo ucfirst("php developer") . "\n";

    // ucwords()
    echo ucwords("php developer") . "\n";

    // trim() / ltrim() / rtrim()
    $str = " hello ";
    echo strlen($str) . "\n";

    echo trim($str) . "\n";
    echo strlen(trim($str)) . "\n";

    echo ltrim($str) . "\n";
    echo strlen(ltrim($str)) . "\n";

    echo rtrim($str) . "\n";
    echo strlen(rtrim($str)) . "\n";

?>