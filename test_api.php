<?php

function testEndpoint($name, $url, $method = 'GET', $data = null) {
    echo "========================================\n";
    echo "Testing: $name\n";
    echo "URL: $url [$method]\n";
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);

    if ($data !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    echo "HTTP Code: $httpCode\n";
    echo "Response JSON:\n" . json_encode(json_decode($response), JSON_PRETTY_PRINT) . "\n\n";
}

// 1. Test GET /tasks
testEndpoint('GET /api/tasks', 'http://127.0.0.1:8000/api/tasks');

// 2. Test POST /login (valid credentials)
testEndpoint('POST /api/login (Success)', 'http://127.0.0.1:8000/api/login', 'POST', [
    'email' => 'admin@example.com',
    'password' => 'password123'
]);

// 3. Test POST /login (invalid credentials)
testEndpoint('POST /api/login (Validation Error)', 'http://127.0.0.1:8000/api/login', 'POST', [
    'email' => 'invalid-email',
    'password' => ''
]);

// 4. Test POST /tasks (create new task)
testEndpoint('POST /api/tasks (Create Task)', 'http://127.0.0.1:8000/api/tasks', 'POST', [
    'title' => 'Build Flutter App Integration',
    'description' => 'Connect Flutter mobile screen with REST API.',
    'status' => 'pending'
]);
