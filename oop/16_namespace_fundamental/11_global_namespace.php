<?php 
    namespace App\Models;

    class User {
        public function getDate() {
            $date = new \DateTime();

            echo $date->format('Y-m-d') . "\n";
        }
    }

    $user = new User();

    $user->getDate();

?>