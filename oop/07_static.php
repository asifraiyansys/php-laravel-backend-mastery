<?php
    class User {
        public static $name = "Asif";
        public static $city = "Dhaka";

        public static function showName() {
            echo self::$name . "\n";
        }

        public static function showCity() {
            echo static::$city . "\n";
        }
    }

    User::showName();
    User::showCity();
?>