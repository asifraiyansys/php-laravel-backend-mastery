<?php
    $users  = [
        [
            "name" => "Asif Raiyan",
            "age" => 26,
        ],
                [
            "name" => "Mohammad Sabbir",
            "age" => 24,
        ],
                [
            "name" => "Md Tamim",
            "age" => 13,
        ],
    ];


    echo $users[0]["name"] . "\n";
    echo $users[1]["age"] . "\n";


    foreach($users as $user) {
        echo $user["name"] . "-" . $user["age"] ."\n";
    }
?>