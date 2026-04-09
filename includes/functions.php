<?php
session_start();

define('DATA_DIR', __DIR__ . '/../data');
define('DATA_FILE', DATA_DIR . '/data.json');

if (!is_dir(DATA_DIR)) mkdir(DATA_DIR, 0777, true);

function loadData() {
    if (!file_exists(DATA_FILE)) {
        $default = [
            'users' => [],
            'stories' => [
                ['id' => 1, 'name' => 'Маша, 7 лет', 'text' => 'Маша обрела новую семью благодаря вашей помощи.'],
                ['id' => 2, 'name' => 'Артем, 10 лет', 'text' => 'Артем снова здоров и ходит в школу.']
            ],
            'news' => [
                ['id' => 1, 'title' => 'Благотворительный праздник для детей', 'date' => date('Y-m-d')],
                ['id' => 2, 'title' => 'Сбор средств на лечение завершён', 'date' => date('Y-m-d', strtotime('-3 days'))]
            ]
        ];
        saveData($default);
        return $default;
    }
    
    $content = file_get_contents(DATA_FILE);
    $data = json_decode($content, true);
    
    if (!is_array($data)) {
        $data = ['users' => [], 'stories' => [], 'news' => []];
    }
    
    // Гарантируем наличие разделов и заполняем, если пусто
    if (!isset($data['users'])) $data['users'] = [];
    if (!isset($data['stories']) || empty($data['stories'])) {
        $data['stories'] = [
            ['id' => 1, 'name' => 'Маша, 7 лет', 'text' => 'Маша обрела новую семью благодаря вашей помощи.'],
            ['id' => 2, 'name' => 'Артем, 10 лет', 'text' => 'Артем снова здоров и ходит в школу.']
        ];
    }
    if (!isset($data['news']) || empty($data['news'])) {
        $data['news'] = [
            ['id' => 1, 'title' => 'Благотворительный праздник для детей', 'date' => date('Y-m-d')],
            ['id' => 2, 'title' => 'Сбор средств на лечение завершён', 'date' => date('Y-m-d', strtotime('-3 days'))]
        ];
    }
    
    saveData($data);
    return $data;
}

function saveData($data) {
    file_put_contents(DATA_FILE, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Миграция старых данных (deeds -> helps)
function migrateDeedsToHelps() {
    $data = loadData();
    $changed = false;
    if (isset($data['users']) && is_array($data['users'])) {
        foreach ($data['users'] as &$user) {
            if (isset($user['deeds'])) {
                $user['helps'] = $user['deeds'];
                unset($user['deeds']);
                $changed = true;
            } elseif (!isset($user['helps'])) {
                $user['helps'] = [];
                $changed = true;
            }
        }
    }
    if ($changed) saveData($data);
}
migrateDeedsToHelps();

// ---- Пользователи ----
function getUserByLogin($login) {
    $data = loadData();
    if (!isset($data['users']) || !is_array($data['users'])) return null;
    foreach ($data['users'] as $user) {
        if ($user['login'] === $login) return $user;
    }
    return null;
}

function getUserById($id) {
    $data = loadData();
    if (!isset($data['users']) || !is_array($data['users'])) return null;
    foreach ($data['users'] as $user) {
        if ($user['id'] == $id) return $user;
    }
    return null;
}

function addUser($login, $password) {
    $data = loadData();
    if (!isset($data['users'])) $data['users'] = [];
    if (getUserByLogin($login)) return false;
    
    $newId = empty($data['users']) ? 1 : max(array_column($data['users'], 'id')) + 1;
    $data['users'][] = [
        'id' => $newId,
        'login' => $login,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'helps' => []
    ];
    saveData($data);
    return $newId;
}

function authenticate($login, $password) {
    $user = getUserByLogin($login);
    return ($user && password_verify($password, $user['password_hash'])) ? $user : null;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function currentUserId() {
    return $_SESSION['user_id'] ?? null;
}

// ---- Помощь (helps) ----
function addHelp($userId, $type, $title, $description) {
    $data = loadData();
    if (!isset($data['users']) || !is_array($data['users'])) return false;
    foreach ($data['users'] as &$user) {
        if ($user['id'] == $userId) {
            if (!isset($user['helps'])) $user['helps'] = [];
            $user['helps'][] = [
                'id' => uniqid('help_'),
                'type' => $type,
                'title' => htmlspecialchars($title, ENT_QUOTES, 'UTF-8'),
                'description' => htmlspecialchars($description, ENT_QUOTES, 'UTF-8'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            saveData($data);
            return true;
        }
    }
    return false;
}

function getHelps($userId) {
    $user = getUserById($userId);
    return ($user && isset($user['helps']) && is_array($user['helps'])) ? $user['helps'] : [];
}

function deleteHelp($userId, $helpId) {
    $data = loadData();
    if (!isset($data['users']) || !is_array($data['users'])) return false;
    foreach ($data['users'] as &$user) {
        if ($user['id'] == $userId) {
            if (!isset($user['helps']) || !is_array($user['helps'])) return false;
            foreach ($user['helps'] as $key => $help) {
                if ($help['id'] === $helpId) {
                    array_splice($user['helps'], $key, 1);
                    saveData($data);
                    return true;
                }
            }
        }
    }
    return false;
}

function updateHelp($userId, $helpId, $type, $title, $description) {
    $data = loadData();
    if (!isset($data['users']) || !is_array($data['users'])) return false;
    foreach ($data['users'] as &$user) {
        if ($user['id'] == $userId) {
            if (!isset($user['helps']) || !is_array($user['helps'])) return false;
            foreach ($user['helps'] as &$help) {
                if ($help['id'] === $helpId) {
                    $help['type'] = $type;
                    $help['title'] = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
                    $help['description'] = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
                    saveData($data);
                    return true;
                }
            }
        }
    }
    return false;
}

// ---- Для главной страницы ----
function getStories() {
    $data = loadData();
    return (isset($data['stories']) && is_array($data['stories'])) ? $data['stories'] : [];
}

function getNews() {
    $data = loadData();
    return (isset($data['news']) && is_array($data['news'])) ? $data['news'] : [];
}