<?php
header('Content-Type: application/json');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$delayMicroseconds = 200000; 
usleep($delayMicroseconds);

http_response_code(200);
echo json_encode([
    'status' => 'success',
    'id' => $id,
    'message' => 'Данные успешно получены'
]);