<?php
    declare(strict_types=1);
    
    namespace App\Models;

    class Calculator {
        public function add(int $a, int $b): int {
            return $a + $b;
        }
    }

    $calculator = new Calculator();

   // $calculator->add("10", 20);
   echo  $calculator->add(10, 20);
   echo "\n";
?>