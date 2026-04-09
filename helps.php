<?php
require_once 'includes/functions.php';
requireLogin();
include 'includes/header.php';
?>

<div class="deeds-page">
    <div class="page-header">
        <h2><i class="fas fa-hands-helping"></i> Моя помощь детям</h2>
        <button id="addHelpBtn" class="btn btn-primary"><i class="fas fa-plus"></i> Добавить помощь</button>
    </div>
    
    <div id="helpsList" class="deeds-list">
        <div class="loading"><i class="fas fa-spinner fa-pulse"></i> Загрузка...</div>
    </div>
</div>

<div id="helpModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3 id="modalTitle">Добавить помощь</h3>
        <form id="helpForm">
            <input type="hidden" id="helpId">
            <div class="form-group">
                <label>Тип помощи</label>
                <select id="helpType" required>
                    <option value="donation">💰 Пожертвование</option>
                    <option value="volunteer">🤝 Волонтёрство</option>
                    <option value="goods">📦 Передача вещей</option>
                    <option value="share">📢 Распространение информации</option>
                </select>
            </div>
            <div class="form-group">
                <label>Заголовок</label>
                <input type="text" id="helpTitle" placeholder="Например: Пожертвовал 1000 руб." required maxlength="100">
            </div>
            <div class="form-group">
                <label>Описание</label>
                <textarea id="helpDesc" rows="3" placeholder="Подробнее..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Сохранить</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>