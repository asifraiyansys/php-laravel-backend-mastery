<?php
    namespace App\Models;

    use DateTime;

    class TestClass {
        public function testFunction () {
            $dateTime = new DateTime();

            echo $dateTime->format('Y-m-d') . "\n";
        }
    }

    $testClass = new TestClass();

    $testClass->testFunction();
?>