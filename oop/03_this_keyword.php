<?php
    class User {
        public $name;

        public function setName($name) {
            $this->name = $name;
        }

        public function greet() {
            echo "Welcome " . $this->name . "\n";
        }
    }

    $user = new User();

    $user->greet();
    $user->setName("Asif Raiyan");
    $user->greet();
    $user->setName("Md Tamim");
    $user->greet();
?>