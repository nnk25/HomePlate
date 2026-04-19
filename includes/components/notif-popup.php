<?php
if (!isset($_SESSION)) { session_start(); }
require_once __DIR__ . '/../url_helpers.php';
?>
<style>
    .notif-container {
        position: relative;
        display: inline-block;
    }

    .notif-bell {
        cursor: pointer;
        position: relative;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .notif-badge {
        position: absolute;
        top: 4px;
        right: 4px;
        background: #e74c3c;
        color: #fff;
        font-weight: 700;
        font-size: 11px;
        padding: 2px 6px;
        border-radius: 12px;
        min-width: 18px;
        text-align: center;
    }

    .notif-popup {
        position: absolute;
        right: 0;
        top: 44px;
        width: 360px;
        max-height: 420px;
        background: #fff;
        box-shadow: 0 6px 18px rgba(0, 0, 0, .12);
        border-radius: 8px;
        overflow: hidden;
        display: none;
        z-index: 9999;
        font-family: Arial, Helvetica, sans-serif;
    }

    .notif-header {
        padding: 10px 12px;
        border-bottom: 1px solid #eee;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .notif-list {
        max-height: 320px;
        overflow: auto;
    }

    .notif-item {
        padding: 10px 12px;
        border-bottom: 1px solid #f5f5f5;
        display: flex;
        gap: 8px;
        align-items: flex-start;
    }

    .notif-item.unread {
        background: #f7fbff;
    }

    .notif-item .meta {
        flex: 1;
    }

    .notif-item .title {
        font-weight: 600;
        margin-bottom: 4px;
        font-size: 14px;
    }

    .notif-item .msg {
        font-size: 13px;
        color: #555;
    }

    .notif-item .time {
        font-size: 11px;
        color: #999;
        margin-top: 6px;
    }

    .notif-item .actions {
        margin-left: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .notif-mark {
        cursor: pointer;
        background: transparent;
        border: 0;
        color: black;
        font-size: 14px;
    }

    .notif-footer {
        padding: 10px;
        border-top: 1px solid #eee;
    }

    .notif-footer button {
        width: 100%;
        padding: 10px;
        background: black;
        color: #fff;
        border: 0;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
    }

    .notif-empty {
        padding: 16px;
        text-align: center;
        color: #666;
    }

    @media (max-width:420px) {
        .notif-popup {
            right: 8px;
            left: 8px;
            width: auto;
        }
    }
</style>

<div class="notif-container notification-popup">
    <i id="notifBell" class="fa-solid fa-bell fa-xl" style="padding: 10px;cursor:pointer;color: rgb(255, 255, 255);"></i>

    <div id="notifPopup" class="notif-popup" aria-hidden="true">
        <div class="notif-header">
            <div>Notifications</div>
            <div id="notifRefresh" style="cursor:pointer;color:black;font-weight:600">Refresh</div>
        </div>
        <div id="notifList" class="notif-list">
            <div class="notif-empty">Loading...</div>
        </div>
        <div class="notif-footer">
            <button id="markAllBtn">Mark all as read</button>
        </div>
    </div>
</div>

<script>
(() => {
    const bell = document.getElementById('notifBell');
    const popup = document.getElementById('notifPopup');
    const badge = document.getElementById('notificationCount');
    const list = document.getElementById('notifList');
    const refreshBtn = document.getElementById('notifRefresh');
    const markAllBtn = document.getElementById('markAllBtn');

    let cached = [];

    function togglePopup() {
        const isOpen = popup.style.display === 'block';
        popup.style.display = isOpen ? 'none' : 'block';
        popup.setAttribute('aria-hidden', isOpen ? 'true' : 'false');
        if (!isOpen) loadNotifications();
    }

    async function fetchJson(url, opts = {}) {
        opts.credentials = 'same-origin';
        if (!opts.headers) opts.headers = {};
        if (opts.body && typeof opts.body === 'object') {
            opts.headers['Content-Type'] = 'application/json';
            opts.body = JSON.stringify(opts.body);
        }
        const r = await fetch(url, opts);
        return r.json();
    }

    async function loadNotifications() {
        list.innerHTML = '<div class="notif-empty">Loading...</div>';
        try {
            const res = await fetchJson("<?= base_path('api/getNotifications.php') ?>");
            if (!res.success) {
                list.innerHTML = '<div class="notif-empty">Unable to fetch</div>';
                return;
            }
            cached = res.data || [];
            renderList(cached);
            updateBadge(res.unseen_count || 0);
        } catch (e) {
            list.innerHTML = '<div class="notif-empty">Error loading notifications</div>' + e.message;
            console.error(e);
        }
    }

    function updateBadge(count) {
        if (count && count > 0) {
            badge.style.display = 'inline-block';
            badge.textContent = count > 99 ? '99+' : count;
        } else {
            badge.style.display = 'none';
        }
    }

    function renderList(items) {
        if (!items || items.length === 0) {
            list.innerHTML = '<div class="notif-empty">No notifications</div>';
            return;
        }
            const html = items.map(n => {
            const unreadClass = n.is_read == 0 ? ' unread' : '';
            // Ensure timestamp string is ISO-like for reliable parsing in browsers,
            // then format explicitly for Asia/Colombo display.
            const timeStr = (n.created_at || '').replace(' ', 'T');
            const time = new Date(timeStr).toLocaleString(undefined, { timeZone: 'Asia/Colombo' });
            return `
                <div class="notif-item${unreadClass}" data-id="${n.id}">
                    <div class="meta">
                        <div class="title">${escapeHtml(n.title)}</div>
                        <div class="msg">${escapeHtml(n.message)}</div>
                        <div class="time">${time}</div>
                    </div>
                    <div class="actions">
                        ${n.is_read == 0 ? `<button class="notif-mark" data-id="${n.id}" title="Mark as read">✓</button>` : ''}
                    </div>
                </div>
            `;
        }).join('');
        list.innerHTML = html;

        // attach handlers
        list.querySelectorAll('.notif-mark').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                const id = btn.getAttribute('data-id');
                await markAsRead(id, true);
            });
        });
    }

    async function markAsRead(id, updateUi = true) {
        try {
            const res = await fetchJson("<?= base_path('api/markNotification.php') ?>", {
                method: 'POST',
                body: {
                    id: id
                }
            });
            if (res.success) {
                if (updateUi) {
                    // update cached and UI
                    // cached = cached.map(n => n.id == id ? Object.assign({}, n, { is_read: 1 }) : n);
                    // renderList(cached);
                    loadNotifications();
                    // update badge count by reloading unseen
                    // const r2 = await fetchJson('/api/getNotifications.php');
                    // updateBadge(r2.unseen_count || 0);
                }
            }
        } catch (e) {
            console.error(e);
        }
    }

    async function markAll() {
        try {
            markAllBtn.disabled = true;
            const res = await fetchJson("<?= base_path('api/markAllNotifications.php') ?>", {
                method: 'POST'
            });
            if (res.success) {
                // cached = cached.map(n => Object.assign({}, n, { is_read: 1 }));
                // renderList(cached);
                // updateBadge(0);
                loadNotifications()
            }
        } catch (e) {
            console.error(e);
        }
        markAllBtn.disabled = false;
    }

    function escapeHtml(s) {
        return (s + '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            '\'': '&#39;'
        } [c]));
    }

    bell.addEventListener('click', togglePopup);
    refreshBtn.addEventListener('click', loadNotifications);
    markAllBtn.addEventListener('click', markAll);

    // close when clicking outside
    document.addEventListener('click', (e) => {
        if (!popup.contains(e.target) && !bell.contains(e.target)) {
            popup.style.display = 'none';
            popup.setAttribute('aria-hidden', 'true');
        }
    });


    (async function initBadge() {
        try {
            const r = await fetchJson("<?= base_path('api/getNotifications.php') ?>");
            console.log("Fetching notifications for badge...");
            if (r.success) {
                count = r.unseen_count || 0;
                if (count && count > 0) {
                    const badge = document.getElementById('notificationCount');
                    badge.style.display = 'inline-block';
                    badge.textContent = count > 99 ? '99+' : count;
                } else {
                    badge.style.display = 'none';
                }
            }
        } catch (e) {
            /* ignore */
        }
    })();

    setInterval(loadNotifications, 5 * 1000); 


})();
</script>