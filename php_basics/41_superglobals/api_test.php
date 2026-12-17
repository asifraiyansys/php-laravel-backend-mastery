<?php
declare(strict_types=1);

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $data = [
        'method' => 'GET',
        'query' => $_GET,
        'message' => 'This is GET response',
    ];
    echo json_encode($data);
    exit;
}

if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    $body = json_decode($raw, true) ?? [];

    $data = [
        'method' => 'POST',
        'body' => $body,
        'post' => $_POST,
        'message' => 'This is POST response',
    ];
    echo json_encode($data);
    exit;
}

http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);