<?php
require_once 'includes/functions.php';
requireLogin();
$userId = currentUserId();
$user = getUserById($userId);
if (!$user) { session_destroy(); header('Location: login.php'); exit; }

$helps = $user['helps'] ?? [];
$stats = ['donation' => 0, 'volunteer' => 0, 'goods' => 0, 'share' => 0];
foreach ($helps as $h) $stats[$h['type']]++;
$total = array_sum($stats);
include 'includes/header.php';
?>

<div class="cabinet">
    <div class="cabinet-header">
        <i class="fas fa-user-circle"></i>
        <h2>Личный кабинет</h2>
    </div>
    <div class="cabinet-info">
        <div class="info-card"><i class="fas fa-user"></i><div><label>Логин</label><p><?= htmlspecialchars($user['login']) ?></p></div></div>
        <div class="info-card"><i class="fas fa-hands-helping"></i><div><label>Всего помощи</label><p><?= $total ?></p></div></div>
    </div>
    <div class="cabinet-info">
        <div class="info-card"><i class="fas fa-donate"></i><div><label>Пожертвований</label><p><?= $stats['donation'] ?></p></div></div>
        <div class="info-card"><i class="fas fa-hands-helping"></i><div><label>Волонтёрств</label><p><?= $stats['volunteer'] ?></p></div></div>
        <div class="info-card"><i class="fas fa-box-open"></i><div><label>Вещей</label><p><?= $stats['goods'] ?></p></div></div>
        <div class="info-card"><i class="fas fa-share-alt"></i><div><label>Распространений</label><p><?= $stats['share'] ?></p></div></div>
    </div>
    <div class="cabinet-actions">
        <a href="helps.php" class="btn btn-primary"><i class="fas fa-list-ul"></i> Моя помощь</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>