<?php
    trait Timestamps {
        public function createAt(): string {
            return date('Y-m-d H:i:s');
        }
    }

    class User {
        use Timestamps;
    }

    $user = new User();

    echo $user->createAt() . "\n";

?>