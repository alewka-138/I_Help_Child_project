<?php
require_once 'includes/functions.php';
if (isLoggedIn()) { header('Location: cabinet.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (strlen($login) < 3) {
        $error = 'Логин должен быть не менее 3 символов';
    } elseif (strlen($password) < 4) {
        $error = 'Пароль должен быть не менее 4 символов';
    } elseif ($password !== $confirm) {
        $error = 'Пароли не совпадают';
    } elseif (getUserByLogin($login)) {
        $error = 'Логин уже занят';
    } else {
        $id = addUser($login, $password);
        if ($id) {
            $_SESSION['user_id'] = $id;
            header('Location: helps.php');
            exit;
        } else {
            $error = 'Ошибка регистрации';
        }
    }
}
include 'includes/header.php';
?>

<div class="auth-form">
    <h2>Регистрация</h2>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="form-group">
            <label>Логин (мин. 3 символа)</label>
            <input type="text" name="login" required>
        </div>
        <div class="form-group">
            <label>Пароль (мин. 4 символа)</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Повторите пароль</label>
            <input type="password" name="confirm" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Зарегистрироваться</button>
    </form>
    <p class="auth-link">Уже есть аккаунт? <a href="login.php">Войти</a></p>
</div>

<?php include 'includes/footer.php'; ?>