document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('helpsList');
    if (!container) return;

    const modal = document.getElementById('helpModal');
    const addBtn = document.getElementById('addHelpBtn');
    const closeSpan = document.querySelector('.close');
    const form = document.getElementById('helpForm');
    const modalTitle = document.getElementById('modalTitle');
    const helpIdField = document.getElementById('helpId');
    const typeField = document.getElementById('helpType');
    const titleField = document.getElementById('helpTitle');
    const descField = document.getElementById('helpDesc');
    let currentEditId = null;

    function showToast(message, type = 'success') {
        let toast = document.getElementById('toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'toast';
            toast.className = 'toast';
            document.body.appendChild(toast);
        }
        toast.textContent = message;
        toast.className = `toast ${type} show`;
        setTimeout(() => toast.classList.remove('show'), 3000);
    }

    const baseUrl = typeof BASE_URL !== 'undefined' ? BASE_URL : '';

    async function loadHelps() {
        try {
            const res = await fetch(baseUrl + 'api/get_helps.php');
            const data = await res.json();
            if (data.success) {
                renderHelps(data.helps);
            } else {
                container.innerHTML = '<div class="error"><i class="fas fa-exclamation-triangle"></i> ' + (data.error || 'Ошибка загрузки') + '</div>';
            }
        } catch (err) {
            container.innerHTML = '<div class="error">Ошибка соединения с сервером</div>';
        }
    }

    function getIconByType(type) {
        const map = { donation: 'fa-coins', volunteer: 'fa-hands-helping', goods: 'fa-box-open', share: 'fa-share-alt' };
        return map[type] || 'fa-star';
    }

    function escapeHtml(str) {
        return str.replace(/[&<>]/g, function(m) {
            if (m === '&') return '&amp;';
            if (m === '<') return '&lt;';
            if (m === '>') return '&gt;';
            return m;
        });
    }

    function renderHelps(helps) {
        if (helps.length === 0) {
            container.innerHTML = '<div class="empty-state"><i class="fas fa-smile-wink"></i><p>Вы ещё не помогали детям.<br>Добавьте первую помощь!</p></div>';
            return;
        }
        container.innerHTML = helps.map(help => `
            <div class="deed-card" data-id="${help.id}">
                <div class="deed-icon">
                    <i class="fas ${getIconByType(help.type)}"></i>
                </div>
                <div class="deed-info">
                    <h3>${escapeHtml(help.title)}</h3>
                    <p>${escapeHtml(help.description)}</p>
                    <div class="deed-date">
                        <i class="far fa-calendar-alt"></i> ${help.created_at}
                    </div>
                </div>
                <div class="deed-actions">
                    <button class="edit-btn" data-id="${help.id}" data-type="${help.type}" data-title="${escapeHtml(help.title)}" data-desc="${escapeHtml(help.description)}"><i class="fas fa-edit"></i></button>
                    <button class="delete-btn" data-id="${help.id}"><i class="fas fa-trash-alt"></i></button>
                </div>
            </div>
        `).join('');

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => openEditModal(btn.dataset.id, btn.dataset.type, btn.dataset.title, btn.dataset.desc));
        });
        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', () => { if (confirm('Удалить этот случай помощи?')) deleteHelp(btn.dataset.id); });
        });
    }

    function openModal(editMode, id, type, title, desc) {
        modal.style.display = 'flex';
        if (editMode) {
            modalTitle.innerText = 'Редактировать помощь';
            helpIdField.value = id;
            typeField.value = type;
            titleField.value = title;
            descField.value = desc;
            currentEditId = id;
        } else {
            modalTitle.innerText = 'Добавить помощь';
            helpIdField.value = '';
            typeField.value = 'donation';
            titleField.value = '';
            descField.value = '';
            currentEditId = null;
        }
    }

    function openEditModal(id, type, title, desc) {
        openModal(true, id, type, title, desc);
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    async function addHelp(type, title, description) {
        const formData = new FormData();
        formData.append('type', type);
        formData.append('title', title);
        formData.append('description', description);
        try {
            const res = await fetch(baseUrl + 'api/add_help.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.success) {
                showToast('Помощь добавлена!', 'success');
                loadHelps();
                closeModal();
            } else {
                showToast(data.error || 'Ошибка добавления', 'error');
            }
        } catch (err) {
            showToast('Ошибка соединения', 'error');
        }
    }

    async function updateHelp(id, type, title, description) {
        const formData = new FormData();
        formData.append('id', id);
        formData.append('type', type);
        formData.append('title', title);
        formData.append('description', description);
        try {
            const res = await fetch(baseUrl + 'api/update_help.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.success) {
                showToast('Помощь обновлена', 'success');
                loadHelps();
                closeModal();
            } else {
                showToast(data.error || 'Ошибка обновления', 'error');
            }
        } catch (err) {
            showToast('Ошибка соединения', 'error');
        }
    }

    async function deleteHelp(id) {
        const formData = new FormData();
        formData.append('id', id);
        try {
            const res = await fetch(baseUrl + 'api/delete_help.php', { method: 'POST', body: formData });
            const data = await res.json();
            if (data.success) {
                showToast('Помощь удалена', 'success');
                loadHelps();
            } else {
                showToast(data.error || 'Ошибка удаления', 'error');
            }
        } catch (err) {
            showToast('Ошибка соединения', 'error');
        }
    }

    addBtn.addEventListener('click', () => openModal(false));
    closeSpan.addEventListener('click', closeModal);
    window.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const type = typeField.value;
        const title = titleField.value.trim();
        const desc = descField.value.trim();
        if (!title || !desc) return showToast('Заполните все поля', 'error');
        if (currentEditId) updateHelp(currentEditId, type, title, desc);
        else addHelp(type, title, desc);
    });
    loadHelps();
});