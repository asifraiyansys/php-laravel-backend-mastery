<?php
    class Animal {
        public function speak(){}
    }

    class Dog extends Animal {
        public function speak() {
            echo "Bark.\n";
        }
    }

    class Cat extends Animal {
        public function speak() {
            echo "Mew.\n";
        }
    }

    $animals = [new Dog(), new Cat()];

    foreach($animals as $animal) {
        $animal->speak();
    }
?>