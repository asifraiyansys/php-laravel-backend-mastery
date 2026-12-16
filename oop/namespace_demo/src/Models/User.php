<?php
declare(strict_types=1);

namespace App\Models;

class User {
    public function __construct(private string $name) {}

    public function greet(): string {
        return "Hello, I am {$this->name}";
    }
}