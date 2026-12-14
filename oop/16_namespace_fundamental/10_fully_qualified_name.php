<?php

namespace App\Models {
    class User {
        public function getName() {
            echo "Asif Raiyan\n";
        }
    }
}

namespace App\Controllers {
    class UserController {
        public function index() {

            $user = new \App\Models\User();

            $user->getName();
        }
    }

    $userController = new UserController();

    $userController->index();
}