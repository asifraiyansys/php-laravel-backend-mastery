<?php

require 'vendor/autoload.php';

use Monolog\Logger;
use Monolog\Handler\StreamHandler;

$log = new Logger('my_app');

$log->pushHandler(
    new StreamHandler(__DIR__ . '/app.log', Logger::WARNING)
);

$log->warning('This is a warning message');

echo "Log Created Successfully!";