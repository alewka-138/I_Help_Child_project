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

$type = $_POST['type'] ?? '';
$title = trim($_POST['title'] ?? '');
$desc = trim($_POST['description'] ?? '');

if (empty($type) || empty($title) || empty($desc)) {
    echo json_encode(['error' => 'Заполните все поля']);
    exit;
}

$result = addHelp(currentUserId(), $type, $title, $desc);
echo json_encode(['success' => $result]);