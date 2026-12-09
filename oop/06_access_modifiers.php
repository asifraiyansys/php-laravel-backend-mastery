<?php
    
    class Father {
        public $name;
        private $password;
        protected $city = "Dhaka";

        public function setPassword($pass) {
            $this->password = $pass;
        }    

        public function showInfo() {
            echo "Father's Name: ". $this->name . "\n";
            echo "Father's City: ". $this->city . "\n";
            echo "Father's Password: ". $this->password . "\n";
        }

    }

    class Son extends Father{
        public function cityName() {
            echo "City :" . $this->city . "\n";
        }
    }

    $father = new Father();

    $father->name = "Asif Raiyan";
    $father->setPassword("secret123");

    $father->showInfo();

    $son = new Son();
    $son->cityName();

?>