<?php
require_once 'includes/functions.php';
if (isLoggedIn()) { header('Location: cabinet.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $user = authenticate($login, $password);
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: helps.php');
        exit;
    } else {
        $error = 'Неверный логин или пароль';
    }
}
include 'includes/header.php';
?>

<div class="auth-form">
    <h2>Вход в аккаунт</h2>
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="form-group">
            <label>Логин</label>
            <input type="text" name="login" required autofocus>
        </div>
        <div class="form-group">
            <label>Пароль</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Войти</button>
    </form>
    <p class="auth-link">Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
</div>

<?php include 'includes/footer.php'; ?>