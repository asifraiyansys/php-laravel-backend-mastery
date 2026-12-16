<?php
declare(strict_types=1);

require 'vendor/autoload.php';

use App\Models\User;
use App\Services\EmailService;

$user = new User("Asif");
echo $user->greet() . "\n";

$email = new EmailService();
echo $email->send("asif@example.com", "Welcome!") . "\n";