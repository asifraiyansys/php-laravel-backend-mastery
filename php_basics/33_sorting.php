<?php
    $numbers = [2,4,1,3,];
    print_r($numbers);

    // sort()
    sort($numbers);
    print_r($numbers);


    $arr = [3,2,1,4,6,5];
    print_r($arr);
    // rsort()
    rsort($arr);
    print_r($arr);

    $alphabets = [
        "b" => 2,
        "a" => 1,
        "c" => 3,
    ];
    print_r($alphabets);

    // ksort()
    ksort($alphabets);
    print_r($alphabets);

    // krsort()
    krsort($alphabets);
    print_r($alphabets);

  
    $users = [
        [
            "name" => "Asif",
            "age" => 30,
        ],
        [
            "name" => "Sabbir",
            "age" => 26,
        ],

    ];
    print_r($users);
    
    // usort()
    usort($users, fn($a, $b) => $a["age"] - $b["age"]);
    print_r($users);


?>