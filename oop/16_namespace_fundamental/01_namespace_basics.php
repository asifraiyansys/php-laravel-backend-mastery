<?php
    namespace App\Models;

    class User {
        public function greet() {
            echo "Welcome to PHP Journey.";
        }
    }

    $user = new User();

    $user->greet();
    
?>