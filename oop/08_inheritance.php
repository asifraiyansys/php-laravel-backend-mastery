<?php
    class Animal {
        public $name;

        public function __construct ($name) {
            $this->name = $name;
        }

        public function eating() {
            echo $this->name . " is eating\n";
        }
    }

    class Cat extends Animal {
        public function walk() {
            echo $this->name . " is walking in the field.\n";
        }
    }

    $cat = new Cat("Cat");

    $cat->eating();

    $cat->walk();


?>