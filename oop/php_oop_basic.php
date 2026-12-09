<?php
declare(strict_types=1);

// 1. Basic class + object
echo "=== Basic ===\n";
class User {
    public $name;
    public $age;

    public function greet() {
        echo "Hello, I am " . $this->name . "\n";
    }
}

$user1 = new User();
$user1->name = "Asif";
$user1->age = 26;
$user1->greet();

// 2. Constructor
echo "\n=== Constructor ===\n";
class User2 {
    public $name;
    public $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function greet() {
        echo "Hello, I am " . $this->name . ", age " . $this->age . "\n";
    }
}

$user2 = new User2("Raiyan", 24);
$user2->greet();

// 3. Access modifiers
echo "\n=== Access Modifiers ===\n";
class Account {
    public $name;
    private $balance = 0;

    public function __construct($name, $balance) {
        $this->name = $name;
        $this->balance = $balance;
    }

    public function getBalance() {
        return $this->balance;
    }

    public function deposit($amount) {
        $this->balance += $amount;
    }
}

$acc = new Account("Asif", 1000);
echo "Balance: " . $acc->getBalance() . "\n";
$acc->deposit(500);
echo "After deposit: " . $acc->getBalance() . "\n";
// echo $acc->balance;   // ❌ Error (private)

// 4. Static
echo "\n=== Static ===\n";
class Counter {
    public static $count = 0;

    public static function increment() {
        self::$count++;
    }
}

Counter::increment();
Counter::increment();
Counter::increment();
echo "Count: " . Counter::$count . "\n";

// 5. Destructor
echo "\n=== Destructor ===\n";
class Demo {
    public function __construct() {
        echo "Object created\n";
    }
    public function __destruct() {
        echo "Object destroyed\n";
    }
}

$demo = new Demo();
unset($demo);   // destroy