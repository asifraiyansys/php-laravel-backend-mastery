<?php
    class Animal {
        public function speak() {
            echo "Some Sound.\n";
        }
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

    $dog = new Dog();
    $dog->speak();

    $cat = new Cat();
    $cat->speak();
?>