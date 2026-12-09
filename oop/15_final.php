
<?php
    final class User {
        public function greet() {
            echo "Good Morning.\n";
        }
    }

    class Admin {
        public $id = 234;

        final public function getId() {
            return $this->id . "\n";
        }
    }

    $user = new User();
    $user->greet();

    $admin = new Admin();
    echo $admin->getId();
?>
