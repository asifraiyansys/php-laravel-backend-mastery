<?php
    $numbers = [1,2,3,4,6,7,8];

    // array_map()
    $doubled = array_map(fn($n) => $n * 2, $numbers);

    print_r($doubled);

    // array_filter()
    $even = array_filter($numbers, fn($n) => $n % 2 == 0);

    print_r($even);

    // array_reduce()
    $sum = array_reduce($numbers, fn($carry, $n)=> $carry + $n, 0);

    echo $sum . "\n";
?>