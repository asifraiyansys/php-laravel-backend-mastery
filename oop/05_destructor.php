
<?php
    class User {

        public $name;
        public $age;

        public function __construct($name, $age) {
            $this->name = $name;
            $this->age = $age;
        }

        public function __destruct() {
            echo "Object Destroyed.\n";
        }
    }

    $user = new User("Asif Raiyan", 26);

    echo "Name: " . $user->name . "\n";
    echo "Age: " . $user->age . "\n";



?>
