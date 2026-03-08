<?php

$url = 'http://127.0.0.1:8000/api/user/update';

$data = [
    '_method' => 'PUT',
    'name' => 'Test User',
    'email' => 'test@example.com',
    'current_password' => 'password123'
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Accept: application/json',
    // Not adding token to see if it reaches Auth middleware
]);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpcode\n";
echo "Response: $response\n";
