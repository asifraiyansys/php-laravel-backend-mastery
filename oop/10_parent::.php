<?php
    class Animal {
        public function speak() {
            echo "Animal speaks.\n";
        }
    }

    class Dog extends Animal {
        public function speak() {
            parent::speak();
            echo "Dog Barks.\n";
        }
    }

    $dog = new Dog();

    $dog->speak();
?>