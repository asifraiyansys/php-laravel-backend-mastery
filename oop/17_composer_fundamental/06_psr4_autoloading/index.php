<?php

require 'vendor/autoload.php';

use App\Models\User;
use App\Services\EmailService;

$user = new User();

$email = new EmailService();

echo $user->greet() . PHP_EOL;

echo $email->send();