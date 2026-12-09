<?php
   abstract class Shape {
       abstract public function area(): float;
    }

    class Circle extends Shape {
        public function area(): float {
            return 3.1416 * 2 * 2;
        }
    }

    $circle = new Circle();

    echo $circle->area() . "\n";
?>