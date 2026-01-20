<?php
// notifications.php
require_once 'api/config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

$isLoggedIn = true;
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi | E-Comarche</title>
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .notif-container { max-width: 800px; margin: 40px auto; padding: 0 20px; }
        .notif-card { background: white; border-radius: 16px; padding: 25px; box-shadow: var(--shadow-sm); }
        .notif-item { display: flex; gap: 20px; padding: 20px; border-bottom: 1px solid var(--border-color); cursor: pointer; transition: background 0.2s; border-radius: 12px; margin-bottom: 5px; position: relative; }
        .notif-item:hover { background: #f8fafc; }
        .notif-item.unread { background: #f0fdf4; border-left: 4px solid var(--primary-color); }
        .notif-icon { width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; }
        .icon-order { background: #e0f2fe; color: #0369a1; }
        .icon-promo { background: #fef9c3; color: #854d0e; }
        .icon-system { background: #f1f5f9; color: #475569; }
        .notif-content { flex-grow: 1; }
        .notif-content h3 { font-size: 1rem; margin-bottom: 5px; color: var(--text-main); }
        .notif-content p { font-size: 0.9rem; color: var(--text-dim); line-height: 1.4; }
        .notif-time { font-size: 0.75rem; color: #94a3b8; margin-top: 8px; }
        .notif-badge { position: absolute; right: 20px; top: 20px; width: 10px; height: 10px; background: var(--primary-color); border-radius: 50%; }
        
        .notif-filter { display: flex; gap: 10px; margin-bottom: 20px; }
        .filter-btn { padding: 8px 16px; border-radius: 20px; border: 1px solid var(--border-color); background: white; cursor: pointer; font-size: 0.85rem; font-weight: 600; transition: all 0.2s; }
        .filter-btn.active { background: var(--primary-color); color: white; border-color: var(--primary-color); }
    </style>
</head>
<body style="background-color: var(--background-gray);">

    <header>
        <div class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-shopping-bag"></i> E-Comarche
            </a>
            <div class="nav-actions">
                <a href="index.php" class="nav-link">Beranda</a>
                <a href="profile.php" class="nav-link" title="Profil Saya"><i class="far fa-user-circle" style="font-size: 1.2rem;"></i></a>
            </div>
        </div>
    </header>

    <main class="notif-container">
        <div class="notif-filter">
            <button class="filter-btn active" onclick="loadNotifications(0)">Semua</button>
            <button class="filter-btn" onclick="loadNotifications(1)">Belum Dibaca</button>
        </div>

        <div class="notif-card" id="notifList">
            <div style="padding: 40px; text-align: center;">
                <i class="fas fa-spinner fa-spin fa-2x" style="color: var(--primary-color);"></i>
                <p style="margin-top: 15px; color: var(--text-dim);">Memuat notifikasi...</p>
            </div>
        </div>
    </main>

    <script>
        async function loadNotifications(unreadOnly = 0) {
            const list = document.getElementById('notifList');
            const btns = document.querySelectorAll('.filter-btn');
            btns.forEach((btn, idx) => btn.classList.toggle('active', idx === unreadOnly));

            try {
                const response = await fetch(`api/get_notifications.php?unread=${unreadOnly}`);
                const result = await response.json();

                if (result.status === 'success') {
                    renderNotifications(result.data);
                } else {
                    list.innerHTML = `<p style="text-align:center; padding: 20px; color: #ef4444;">${result.message}</p>`;
                }
            } catch (error) {
                list.innerHTML = `<p style="text-align:center; padding: 20px; color: #ef4444;">Gagal memuat notifikasi.</p>`;
            }
        }

        function renderNotifications(notifs) {
            const list = document.getElementById('notifList');
            if (notifs.length === 0) {
                list.innerHTML = `
                    <div style="padding: 40px; text-align: center;">
                        <i class="far fa-bell-slash fa-3x" style="color: #cbd5e1; margin-bottom: 20px;"></i>
                        <p style="color: var(--text-dim);">Tidak ada notifikasi untuk saat ini.</p>
                    </div>
                `;
                return;
            }

            list.innerHTML = '';
            notifs.forEach(n => {
                const item = document.createElement('div');
                item.className = `notif-item ${!n.is_read ? 'unread' : ''}`;
                item.onclick = () => markAsRead(n.notification_id, item);

                const icons = {
                    'order': 'fas fa-box',
                    'promo': 'fas fa-tag',
                    'system': 'fas fa-info-circle'
                };

                item.innerHTML = `
                    <div class="notif-icon icon-${n.type}">
                        <i class="${icons[n.type] || icons.system}"></i>
                    </div>
                    <div class="notif-content">
                        <h3>${n.title}</h3>
                        <p>${n.message}</p>
                        <div class="notif-time">${new Date(n.created_at).toLocaleString('id-ID')}</div>
                    </div>
                    ${!n.is_read ? '<div class="notif-badge"></div>' : ''}
                `;
                list.appendChild(item);
            });
        }

        async function markAsRead(id, element) {
            if (!element.classList.contains('unread')) return;

            try {
                const response = await fetch('api/mark_notification_read.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ notification_id: id })
                });
                const result = await response.json();
                if (result.status === 'success') {
                    element.classList.remove('unread');
                    const badge = element.querySelector('.notif-badge');
                    if (badge) badge.remove();
                }
            } catch (error) {
                console.error('Error marking as read:', error);
            }
        }

        document.addEventListener('DOMContentLoaded', () => loadNotifications());
    </script>
</body>
</html>
