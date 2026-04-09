<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Я помогаю детям</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php
    $base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
    ?>
    <script>
        const BASE_URL = '<?= $base_url ?>';
    </script>
</head>
<body>
    <header>
        <div class="container header-flex">
            <div class="logo">
                <a href="index.php"><i class="fas fa-hands-helping"></i> <span>Я помогаю детям</span></a>
            </div>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> <span>Главная</span></a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="cabinet.php"><i class="fas fa-user-circle"></i> <span>Кабинет</span></a>
                    <a href="helps.php"><i class="fas fa-list-alt"></i> <span>Моя помощь</span></a>
                    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Выход</span></a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> <span>Вход</span></a>
                    <a href="register.php"><i class="fas fa-user-plus"></i> <span>Регистрация</span></a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main>
        <div class="container">
            <div id="toast" class="toast"></div>