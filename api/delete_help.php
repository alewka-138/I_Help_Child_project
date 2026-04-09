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

$helpId = $_POST['id'] ?? '';
if (!$helpId) {
    echo json_encode(['error' => 'Не указан ID']);
    exit;
}

$success = deleteHelp(currentUserId(), $helpId);
echo json_encode(['success' => $success]);