<?php
    $numbers = [1,2,3,4];

    // count()
    echo count($numbers) . "\n";

    // array_push()
    array_push($numbers, 5);

    echo count($numbers) . "\n";

    // array_pop()
    array_pop($numbers);

    echo count($numbers) . "\n";

    $user = [
        "name" => "Asif",
        "age" => 26,
    ];

    // array_keys()
    print_r(array_keys($user));

    // array_values()
    print_r(array_values($user));


    $fruits = ["Apple", "Banana", "Orange"];
    
    // in_array()
    var_dump(in_array("Banana", $fruits));

    // array_search()
    echo array_search("Banana", $fruits) . "\n";
?>