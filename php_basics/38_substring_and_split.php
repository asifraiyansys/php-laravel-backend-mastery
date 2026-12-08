<?php
    $text = "PHP Developer";

    // substr()
    echo substr($text, 0, 5) . "\n";
    echo substr($text, 6) . "\n";
    echo substr($text, -5) . "\n";

    // str_split()
    print_r(str_split("Asif"));

    // explode()
    $csv = "Asif,Raiyan,26";
    $parts = explode(",", $csv);
    print_r($parts);

    // implode()
    $parts2 = ["Sabbir", "Islam", "26"];
    echo implode(", ", $parts2) . "\n";
?>