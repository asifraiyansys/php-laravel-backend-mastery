<?php
    namespace App\Controllers;

    use App\Models\User;

    require_once __DIR__ . '/user.php';

    class UserController {
        public function index() {
            $user = new User();

            $user->getName();
        }
    }

    $userController = new UserController();

    $userController->index();
?>