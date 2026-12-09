<?php
    class User {

        // Properties
        public $name = "Asif Raiyan";

        public $age = 26;

        // Methods
        public function display_user_info() {
            echo "Name: " . $this->name . "\n" . "Age: " . $this->age . "\n";
        }
    }

    $user = new User();

    $user->display_user_info();
?>