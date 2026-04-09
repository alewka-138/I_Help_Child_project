<?php
error_reporting(0);
session_start();
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['error' => 'Не авторизован']);
    exit;
}

$helps = getHelps(currentUserId());
echo json_encode(['success' => true, 'helps' => $helps]);