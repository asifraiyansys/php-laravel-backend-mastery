<?php
declare(strict_types=1);

// 1. Inheritance
echo "=== Inheritance ===\n";
class Animal {
    public $name;
    public function __construct($name) {
        $this->name = $name;
    }
    public function eat() {
        echo "$this->name is eating\n";
    }
}

class Dog extends Animal {
    public function bark() {
        echo "$this->name is barking\n";
    }
}

$dog = new Dog("Tommy");
$dog->eat();
$dog->bark();

// 2. Overriding + parent::
echo "\n=== Overriding ===\n";
class Cat extends Animal {
    public function eat() {
        parent::eat();
        echo "$this->name eats quietly\n";
    }
}

$cat = new Cat("Kitty");
$cat->eat();

// 3. Polymorphism
echo "\n=== Polymorphism ===\n";
$animals = [new Dog("Rex"), new Cat("Mimi")];
foreach ($animals as $a) {
    $a->eat();
}

// 4. Abstract class
echo "\n=== Abstract ===\n";
abstract class Shape {
    abstract public function area(): float;
}

class Circle extends Shape {
    public function __construct(private float $r) {}
    public function area(): float {
        return 3.14 * $this->r * $this->r;
    }
}

$c = new Circle(2);
echo "Circle area: " . $c->area() . "\n";

// 5. Interface
echo "\n=== Interface ===\n";
interface Logger {
    public function log(string $msg): void;
}

class FileLogger implements Logger {
    public function log(string $msg): void {
        echo "File: $msg\n";
    }
}

class DbLogger implements Logger {
    public function log(string $msg): void {
        echo "DB: $msg\n";
    }
}

$loggers = [new FileLogger(), new DbLogger()];
foreach ($loggers as $l) {
    $l->log("Test message");
}

// 6. Trait
echo "\n=== Trait ===\n";
trait Timestamps {
    public function createdAt(): string {
        return date('Y-m-d H:i:s');
    }
}

class User {
    use Timestamps;
    public function __construct(public string $name) {}
}

$user = new User("Asif");
echo "Created: " . $user->createdAt() . "\n";

// 7. Final
echo "\n=== Final ===\n";
final class Config {
    public static function get($key) {
        return "value_of_$key";
    }
}

echo Config::get("app_name") . "\n";