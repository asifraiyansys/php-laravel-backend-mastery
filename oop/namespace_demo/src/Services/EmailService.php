<?php
declare(strict_types=1);

namespace App\Services;

class EmailService {
    public function send(string $to, string $msg): string {
        return "Email sent to $to: $msg";
    }
}