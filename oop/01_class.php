<?php
    class User {
        public $name = "Asif Raiyan";

        public $age = 26;

        public function display_user_info() {
            echo "Name: " . $this->name . "\n" . "Age: " . $this->age . "\n";
        }
    }

    $user = new User();

    $user->display_user_info();

    $user->name = "Sabbir Islam";
    $user->age = 24;

    $user->display_user_info();
?>