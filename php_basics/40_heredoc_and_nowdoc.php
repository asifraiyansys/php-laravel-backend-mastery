<?php

    // Heredoc 
    $name = "Asif";
    $text = <<< TEXT
    Hi, $name!
    This is multi-line.
    TEXT;

    echo $text . "\n";

    // Nowdoc 
    $name2 = "Raiyan";
    $text2 = <<< 'TEXT'
    Hi, $name2!
    This is literale.
    TEXT;

    echo $text2 . "\n";

?>