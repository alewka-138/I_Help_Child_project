<?php
require_once 'includes/functions.php';
include 'includes/header.php';
$stories = getStories();
$news = getNews();
?>

<section class="hero">
    <div class="hero-content">
        <h1>Вместе мы можем<br><span>изменить жизнь!</span></h1>
        <p>Помогите детям, оказавшимся в трудной ситуации. Каждый ваш шаг важен.</p>
        <?php if (!isLoggedIn()): ?>
            <div class="hero-buttons">
                <a href="register.php" class="btn btn-primary"><i class="fas fa-hand-holding-heart"></i> Помочь сейчас</a>
                <a href="#how-to-help" class="btn btn-outline">Как помочь</a>
            </div>
        <?php else: ?>
            <a href="helps.php" class="btn btn-primary"><i class="fas fa-history"></i> Моя помощь</a>
        <?php endif; ?>
    </div>
    <div class="hero-image">
        <i class="fas fa-hands-helping"></i>
    </div>
</section>

<section class="features" id="about">
    <h2>О нас</h2>
    <p style="text-align:center; max-width:700px; margin:0 auto 1.5rem;">Мы — организация, которая помогает детям, оказавшимся в трудной жизненной ситуации.</p>
</section>

<section class="features" id="how-to-help">
    <h2>Как вы можете помочь</h2>
    <div class="cards">
        <div class="card"><div class="card-icon"><i class="fas fa-donate"></i></div><h3>Пожертвовать</h3><p>Любая сумма пойдёт на лечение и поддержку детей.</p></div>
        <div class="card"><div class="card-icon"><i class="fas fa-hands-helping"></i></div><h3>Волонтёрство</h3><p>Станьте частью команды, помогите организацией мероприятий.</p></div>
        <div class="card"><div class="card-icon"><i class="fas fa-boxes"></i></div><h3>Передать вещи</h3><p>Одежда, игрушки, канцелярия – всё найдёт своего маленького хозяина.</p></div>
        <div class="card"><div class="card-icon"><i class="fas fa-share-alt"></i></div><h3>Распространить</h3><p>Расскажите о нас друзьям – это тоже помощь.</p></div>
    </div>
</section>

<section class="features">
    <h2>Истории детей</h2>
    <div class="cards">
        <?php if (!empty($stories)): ?>
            <?php foreach ($stories as $story): ?>
            <div class="card">
                <div class="card-icon"><i class="fas fa-child"></i></div>
                <h3><?= htmlspecialchars($story['name']) ?></h3>
                <p><?= htmlspecialchars($story['text']) ?></p>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Нет историй</p>
        <?php endif; ?>
    </div>
</section>

<section class="features">
    <h2>Новости</h2>
    <div class="cards">
        <?php if (!empty($news)): ?>
            <?php foreach ($news as $item): ?>
            <div class="card">
                <div class="card-icon"><i class="fas fa-newspaper"></i></div>
                <h3><?= htmlspecialchars($item['title']) ?></h3>
                <p><small><?= htmlspecialchars($item['date']) ?></small></p>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Нет новостей</p>
        <?php endif; ?>
    </div>
</section>

<section class="features" id="contacts">
    <h2>Контакты</h2>
    <div style="text-align:center;">
        <p><i class="fas fa-phone-alt"></i> +7 (900) 123-45-67</p>
        <p><i class="fas fa-envelope"></i> info@pomogayudetyam.ru</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>