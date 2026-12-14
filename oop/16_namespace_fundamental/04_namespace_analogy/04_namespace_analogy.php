<?php

require_once __DIR__ . '/Models/User.php';
require_once __DIR__ . '/Admin/User.php';

$user1 = new \App\Models\User();

$user2 = new \App\Admin\User();

echo $user1->getName();

echo $user2->getName();