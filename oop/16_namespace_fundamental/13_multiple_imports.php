<?php
    namespace App\Models {
        class User {
            public function getName() {
                echo "Asif Raiyan\n";
            }
        }

    }

    namespace App\Services {
        class PaymentService{
            public function pay() {
                echo "Payment successfully completed.\n";
            }
        }
    }

    namespace App\Messages {
        class Message {
            public function message(){
                echo "HI! How are you?\n";
            }
        }
    }

    namespace App\Controllers {
        use App\Models\User;
        use App\Services\PaymentService;
        use App\Messages\Message as Msg;
        use DateTime;
        use Exception;

        class UserController {
            public function index() {
                $user = new User();
                $paymentService = new PaymentService();
                $msg = new Msg();
                $dateTime = new DateTime();
                $exception = new Exception();

                $user->getName();
                $paymentService->pay();
                $msg->message();

                echo $dateTime->format('Y-m-d') . "\n";
            }
        }

        $userController = new UserController();
        $userController->index();
    }

?>